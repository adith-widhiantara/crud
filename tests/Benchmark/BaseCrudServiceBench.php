<?php

namespace Adithwidhiantara\Crud\Tests\Benchmark;

use Adithwidhiantara\Crud\Dtos\GetAllDto;
use Adithwidhiantara\Crud\Tests\Fixtures\Models\DummyModel;
use Adithwidhiantara\Crud\Tests\Fixtures\Services\DummyService;
use Adithwidhiantara\Crud\Tests\TestCase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PhpBench\Attributes as Bench;

class BaseCrudServiceBench extends TestCase
{
    private DummyService $service;

    public function __construct()
    {
        parent::__construct('Benchmark');
    }

    public function bootLaravel(): void
    {
        parent::setUp();

        if (! Schema::hasTable('dummy_models')) {
            Schema::create('dummy_models', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('age');
                $table->timestamps();
            });
        }

        $this->service = new DummyService;
        \Illuminate\Support\Facades\DB::disableQueryLog();
    }

    // --- GROUP 1: SMALL DATASET (100 Rows) ---

    /**
     * Subject: Service Package Anda
     * Logic: Parsing DTO -> Parse Columns -> Apply Sort -> Paginate
     */
    #[Bench\Revs(10)]
    #[Bench\Iterations(5)]
    #[Bench\BeforeMethods(['bootLaravel', 'seedSmallDataset'])]
    public function benchServiceGetAllSmall()
    {
        $dto = new GetAllDto(
            page: 1,
            perPage: 10,
            search: null,
            filter: [],
            sort: 'name', // Ascending
            showAll: false
        );

        $this->service->getAll($dto);
    }

    /**
     * Baseline: Native Eloquent
     * Logic: Langsung panggil Eloquent query standar
     */
    #[Bench\Revs(10)]
    #[Bench\Iterations(5)]
    #[Bench\BeforeMethods(['bootLaravel', 'seedSmallDataset'])]
    public function benchNativeGetAllSmall()
    {
        // Setara dengan logic service: Order by Name + Paginate 10
        DummyModel::query()
            ->orderBy('name', 'asc')
            ->paginate(10, ['*'], 'page', 1);
    }

    // --- GROUP 2: COMPLEX SEARCH (1,000 Rows) ---

    /**
     * Subject: Service Package Anda
     * Logic: Parsing Search -> Loop Searchable Columns -> Apply OR LIKE -> Paginate
     */
    #[Bench\Revs(5)]
    #[Bench\Iterations(3)]
    #[Bench\BeforeMethods(['bootLaravel', 'seedLargeDataset'])]
    public function benchServiceSearchComplex()
    {
        $dto = new GetAllDto(
            page: 1,
            perPage: 10,
            search: 'User 50',
            filter: [],
            sort: null,
            showAll: false
        );

        $this->service->getAll($dto);
    }

    /**
     * Baseline: Native Eloquent
     * Logic: Manual WHERE closure
     */
    #[Bench\Revs(5)]
    #[Bench\Iterations(3)]
    #[Bench\BeforeMethods(['bootLaravel', 'seedLargeDataset'])]
    public function benchNativeSearchComplex()
    {
        // Setara dengan logic applySearch() untuk kolom 'name'
        DummyModel::query()
            ->where(function ($q) {
                $q->orWhere('name', 'LIKE', '%User 50%');
                // Asumsi: Kita tes search simpel ke 1 kolom dulu agar fair
            })
            ->paginate(10, ['*'], 'page', 1);
    }

    // --- HELPERS (TIDAK BERUBAH) ---

    public function seedSmallDataset(): void
    {
        DummyModel::query()->delete();
        $data = [];
        for ($i = 0; $i < 100; $i++) {
            $data[] = ['name' => "User {$i}", 'age' => rand(20, 50)];
        }
        DummyModel::insert($data);
    }

    public function seedLargeDataset(): void
    {
        DummyModel::query()->delete();
        $chunk = [];
        for ($i = 0; $i < 1000; $i++) {
            $chunk[] = ['name' => "User {$i}", 'age' => rand(20, 50)];
            if (count($chunk) >= 500) {
                DummyModel::insert($chunk);
                $chunk = [];
            }
        }
        if (! empty($chunk)) {
            DummyModel::insert($chunk);
        }
    }
}
