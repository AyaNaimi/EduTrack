<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Evaluation;
use App\Models\Note;
use App\Models\Absence;
use App\Models\Document;
use App\Models\EmploiDuTemps;
use App\Models\ParentModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RoleBasedDataService
{
    /**
     * Get filtered data based on user role
     */
    public function getFilteredData($model, $query = null)
    {
        if (!$query) {
            $query = $model::query();
        }

        $user = Auth::user();
        if (!$user) {
            return $query->whereNull('id'); // Return empty query
        }

        $userContext = Session::get('user_data_context', []);
        
        // If no user context in session, try to get it directly
        if (empty($userContext)) {
            $userContext = $this->getUserDataContext($user);
        }

        switch ($userContext['role'] ?? null) {
            case 'Professeur':
                return $this->filterForProfesseur($model, $query, $userContext);
            
            case 'Eleve':
                return $this->filterForEleve($model, $query, $userContext);
            
            case 'Parent':
                return $this->filterForParent($model, $query, $userContext);
            
            case 'Administrateur':
            case 'Directeur':
            case 'Secretaire':
                return $query; // Admin roles see all data
            
            default:
                return $query->whereNull('id'); // No access
        }
    }

    /**
     * Get user data context for role-based filtering
     */
    protected function getUserDataContext($user)
    {
        $userRole = $user->roles->pluck('name')->first();
        
        $context = [
            'role' => $userRole,
            'user_id' => $user->id,
        ];

        // Add role-specific context
        switch ($userRole) {
            case 'Professeur':
                $professeur = Professeur::where('user_id', $user->id)->first();
                if ($professeur) {
                    $context['professeur_id'] = $professeur->id;
                    $context['matieres_ids'] = $professeur->matieres->pluck('id')->toArray();
                    $context['classes_ids'] = $professeur->classes->pluck('id')->toArray();
                }
                break;
                
            case 'Eleve':
                $eleve = Eleve::where('user_id', $user->id)->first();
                if ($eleve) {
                    $context['eleve_id'] = $eleve->id;
                    $context['classe_id'] = $eleve->classe_id;
                }
                break;
                
            case 'Parent':
                $parent = ParentModel::where('user_id', $user->id)->first();
                if ($parent) {
                    $context['parent_id'] = $parent->id;
                    $context['enfants_ids'] = $parent->eleves->pluck('id')->toArray();
                }
                break;
        }

        return $context;
    }

    /**
     * Filter data for Professeur role
     */
    protected function filterForProfesseur($model, $query, $context)
    {
        switch ($model) {
            case Eleve::class:
                return $query->whereIn('classe_id', $context['classes_ids'] ?? []);
            
            case Evaluation::class:
                return $query->whereIn('matiere_id', $context['matieres_ids'] ?? [])
                            ->orWhere('professeur_id', $context['professeur_id'] ?? null);
            
            case Note::class:
                return $query->whereHas('evaluation', function($q) use ($context) {
                    $q->whereIn('matiere_id', $context['matieres_ids'] ?? [])
                      ->orWhere('professeur_id', $context['professeur_id'] ?? null);
                });
            
            case Absence::class:
                return $query->whereHas('eleve', function($q) use ($context) {
                    $q->whereIn('classe_id', $context['classes_ids'] ?? []);
                });
            
            case Document::class:
                return $query->where('professeur_id', $context['professeur_id'] ?? null)
                            ->orWhere('matiere_id', $context['matieres_ids'] ?? []);
            
            case EmploiDuTemps::class:
                return $query->whereIn('classe_id', $context['classes_ids'] ?? [])
                            ->orWhere('professeur_id', $context['professeur_id'] ?? null);
            
            default:
                return $query;
        }
    }

    /**
     * Filter data for Eleve role
     */
    protected function filterForEleve($model, $query, $context)
    {
        switch ($model) {
            case Note::class:
                return $query->where('eleve_id', $context['eleve_id'] ?? null);
            
            case Absence::class:
                return $query->where('eleve_id', $context['eleve_id'] ?? null);
            
            case EmploiDuTemps::class:
                return $query->where('classe_id', $context['classe_id'] ?? null);
            
            case Document::class:
                return $query->where('classe_id', $context['classe_id'] ?? null)
                            ->orWhere('matiere_id', function($subquery) use ($context) {
                                $subquery->select('matiere_id')
                                        ->from('notes')
                                        ->where('eleve_id', $context['eleve_id'] ?? null)
                                        ->groupBy('matiere_id');
                            });
            
            case Evaluation::class:
                return $query->where('classe_id', $context['classe_id'] ?? null);
            
            default:
                return $query;
        }
    }

    /**
     * Filter data for Parent role
     */
    protected function filterForParent($model, $query, $context)
    {
        switch ($model) {
            case Eleve::class:
                return $query->whereIn('id', $context['enfants_ids'] ?? []);
            
            case Note::class:
                return $query->whereIn('eleve_id', $context['enfants_ids'] ?? []);
            
            case Absence::class:
                return $query->whereIn('eleve_id', $context['enfants_ids'] ?? []);
            
            case EmploiDuTemps::class:
                return $query->whereIn('classe_id', function($subquery) use ($context) {
                    $subquery->select('classe_id')
                            ->from('eleves')
                            ->whereIn('id', $context['enfants_ids'] ?? []);
                });
            
            case Document::class:
                return $query->whereIn('classe_id', function($subquery) use ($context) {
                    $subquery->select('classe_id')
                            ->from('eleves')
                            ->whereIn('id', $context['enfants_ids'] ?? []);
                });
            
            default:
                return $query;
        }
    }

    /**
     * Check if user can access specific resource
     */
    public function canAccessResource($model, $resourceId, $user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }

        if (!$user) {
            return false;
        }

        $userContext = Session::get('user_data_context', []);

        // Admin roles can access everything
        if (in_array($userContext['role'] ?? null, ['Administrateur', 'Directeur', 'Secretaire'])) {
            return true;
        }

        // Get the resource
        $resource = $model::find($resourceId);
        if (!$resource) {
            return false;
        }

        // Apply role-based filtering
        $filteredQuery = $this->getFilteredData($model);
        return $filteredQuery->where('id', $resourceId)->exists();
    }

    /**
     * Get user's accessible classes
     */
    public function getUserClasses()
    {
        $userContext = Session::get('user_data_context', []);
        $user = Auth::user();

        if (!$user || !$userContext) {
            return collect();
        }

        switch ($userContext['role'] ?? null) {
            case 'Professeur':
                return Classe::whereIn('id', $userContext['classes_ids'] ?? [])->get();
            
            case 'Eleve':
                return Classe::where('id', $userContext['classe_id'] ?? null)->get();
            
            case 'Parent':
                return Classe::whereIn('id', function($query) use ($userContext) {
                    $query->select('classe_id')
                          ->from('eleves')
                          ->whereIn('id', $userContext['enfants_ids'] ?? []);
                })->get();
            
            default:
                return Classe::all();
        }
    }

    /**
     * Get user's accessible matieres
     */
    public function getUserMatieres()
    {
        $userContext = Session::get('user_data_context', []);
        $user = Auth::user();

        if (!$user || !$userContext) {
            return collect();
        }

        switch ($userContext['role'] ?? null) {
            case 'Professeur':
                return Matiere::whereIn('id', $userContext['matieres_ids'] ?? [])->get();
            
            case 'Eleve':
                return Matiere::whereIn('id', function($query) use ($userContext) {
                    $query->select('matiere_id')
                          ->from('notes')
                          ->where('eleve_id', $userContext['eleve_id'] ?? null)
                          ->groupBy('matiere_id');
                })->get();
            
            case 'Parent':
                return Matiere::whereIn('id', function($query) use ($userContext) {
                    $query->select('matiere_id')
                          ->from('notes')
                          ->whereIn('eleve_id', $userContext['enfants_ids'] ?? [])
                          ->groupBy('matiere_id');
                })->get();
            
            default:
                return Matiere::all();
        }
    }
}