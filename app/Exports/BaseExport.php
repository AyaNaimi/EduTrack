<?php

namespace App\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

abstract class BaseExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading, ShouldQueue
{
    use Exportable;

    protected int $batchSize = 500;
    protected int $chunkSize = 100;
    protected string $queueName = 'exports';

    /**
     * Get the query for export.
     */
    abstract public function query();

    /**
     * Map each row of data.
     */
    abstract public function map($row): array;

    /**
     * Set batch size for processing.
     */
    public function setBatchSize(int $size): self
    {
        $this->batchSize = $size;
        return $this;
    }

    /**
     * Set chunk size for reading.
     */
    public function chunkSize(): int
    {
        return $this->chunkSize;
    }

    /**
     * Set the queue for this job.
     */
    public function queue(): string
    {
        return $this->queueName;
    }
}
