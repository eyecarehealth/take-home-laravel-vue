<?php

namespace App\UnitOfWork;

use Illuminate\Support\Facades\DB;

class UnitOfWork
{
    private array $new = [];
    private array $dirty = [];
    private array $removed = [];

    public function registerNew($model)
    {
        $this->new[] = $model;
    }

    public function registerDirty($model)
    {
        $this->dirty[] = $model;
    }

    public function registerRemoved($model)
    {
        $this->removed[] = $model;
    }

    public function commit()
    {
        DB::beginTransaction();

        try {
            foreach ($this->new as $m) {
                $m->save();
            }

            foreach ($this->dirty as $m) {
                $m->save();
            }

            foreach ($this->removed as $m) {
                $m->delete();
            }

            DB::commit();

            $this->new = [];
            $this->dirty = [];
            $this->removed = [];

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
