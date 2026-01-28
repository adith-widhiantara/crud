# Changelog

## [1.3.2] - 2026-01-28

### Added

- **Performance Testing**: Added benchmark tests suite to monitor query execution time and memory usage stability.
- **Coverage Expansion**: Added more test cases to cover edge scenarios, ensuring robust code reliability.

### Changed

- **Search Optimization**: Refactored `searchableColumns` logic to utilize Laravel's `whereAny` method for cleaner and more efficient multi-column searching.

## [1.3.1] - 2026-01-10

### Added

- **Unit Tests**: Added unit tests, achieving 99.4% coverage based on SonarQube.
- **Docker Support**: Added `Dockerfile` to facilitate package development using Docker. 

### Changed

-

### Fixed

- **Table Qualification**: Prepended table names to all parent table columns to minimize ambiguous column errors.

## [1.3.0] - 2026-01-07

### Added

- **Dynamic Sorting**: Added `sortableColumns()` to `CrudModel` to whitelist sortable columns. API now supports
  `?sort=field` (asc) and `?sort=-field` (desc).
- **Advanced Filtering**: Added support for logical operators in filtering. Now supports `eq`, `gt`, `gte`, `lt`, `lte`,
  `like`, and `between` (e.g., `filter[price][gte]=100`).
- **DTO Implementation**: Introduced `GetAllDto` to encapsulate `index` parameters, improving type safety and code
  cleanliness in `BaseCrudService`.
- **Ambiguous Column Protection**: Added logic to automatically prepend the table name to filtered columns (e.g.,
  `products.status` instead of `status`) to prevent SQL errors when joining tables.

### Changed

- Refactored `BaseCrudService::getAll()` method signature to accept a single `GetAllDto` object instead of multiple
  individual arguments.
- Updated `BaseCrudController::index()` to map request parameters into `GetAllDto`.

### Fixed

- Fixed potential "Integrity constraint violation: Column is ambiguous" error in `applyFilters` when using joins in
  `extendQuery`.

## 1.2.0 | 2025-01-06

### Added

- **Filtering System**: Menambahkan method `filterableColumns()` pada `CrudModel` untuk whitelist kolom yang aman
  difilter via query string (support exact match, `null`, `!null`, dan array `whereIn`).
- **Advanced Search**: Menambahkan method `searchableColumns()` pada `CrudModel` untuk pencarian global fuzzy (
  `LIKE %...%`).
- **Nested Relation Search**: Fitur search mendukung dot notation (contoh: `category.name`, `posts.comments.body`) untuk
  mencari data di dalam relasi.
- **Query Hook**: Menambahkan method `extendQuery(Builder $query)` pada `BaseCrudService` untuk mempermudah modifikasi
  query (seperti scoping atau sorting custom) tanpa meng-override `getAll`.
- **API Parameters**: Endpoint `index` sekarang menerima parameter `filter[...]` dan `search`.

### Changed

- Method `getAll` pada `BaseCrudService` dan `BaseCrudController` kini menerima argumen tambahan `$filter` dan
  `$search`.

## 1.1.0 | 2025-01-05

### Added

- **Auto Load Relations**: Menambahkan dukungan untuk memuat relasi secara otomatis menggunakan *dot-notation* di dalam
  method `getShowOnListColumns()`.
    - Contoh: `'category.name'` akan otomatis menjalankan `with('category:id,name')`.
    - Sistem secara cerdas menyuntikkan `id` pada partial select relasi untuk memastikan *hydration model* berjalan
      sukses.

### Changed

- **BREAKING CHANGE** pada `BaseCrudService`:
    - Menghapus fallback implisit ke `SELECT *` saat `getShowOnListColumns()` mengembalikan array kosong atau hanya
      kolom relasi.
    - **Strict Mode**: Kini akan melempar `InvalidArgumentException` jika tidak ada kolom lokal (tabel utama) yang
      didefinisikan secara eksplisit. Hal ini untuk mencegah *over-fetching* (query select *) yang tidak disengaja dan
      memaksakan *conscious decision* dari developer terkait data yang diambil.