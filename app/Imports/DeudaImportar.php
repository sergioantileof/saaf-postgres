<?php

namespace App\Imports;

use App\Models\Deuda;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class DeudaImportar implements ToModel, WithBatchInserts, WithChunkReading
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        return new Deuda([
            
        ]);

    }

    public function collection($rows)
    {
                
    }

    public function batchSize(): int
    {
        return 5000;
    }
    
    public function chunkSize(): int
    {
        return 5000;
    }
}
