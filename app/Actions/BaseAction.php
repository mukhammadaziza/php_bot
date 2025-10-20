<?php

namespace App\Actions;

use Exception;
use Illuminate\Support\Facades\DB;

class BaseAction
{
    /**
     * @var bool
     */
    protected bool $useTransactions = true;

    /**
     * @param ...$params
     * @return mixed
     * @throws Exception
     */
    public function execute(...$params): mixed
    {
        if (!method_exists($this, 'handle')) {
            throw new Exception('Method "handle" does not exist in: ' . get_class($this));
        }
        if ($this->useTransactions) {
            try {
                DB::beginTransaction();
                $result = $this->handle(...$params);
                DB::commit();
            }
            catch (Exception $e) {
                DB::rollback();
                throw $e;
            }
        }
        else {
            $result = $this->handle(...$params);
        }

        return $result;
    }
}
