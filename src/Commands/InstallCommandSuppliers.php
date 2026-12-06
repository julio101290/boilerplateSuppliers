<?php

namespace julio101290\boilerplatesuppliers\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Autoload;
use Config\Database;

/**
 * Class InstallCommandSuppliers.
 */
class InstallCommandSuppliers extends BaseCommand
{
    /**
     * The group the command is lumped under
     * when listing commands.
     *
     * @var string
     */
    protected $group = 'boilerplatesuppliers';

    /**
     * The command's name.
     *
     * @var string
     */
    protected $name = 'boilerplatesuppliers:installsuppliers';

    /**
     * The command's short description.
     *
     * @var string
     */
    protected $description = 'Db install for basic boilerplate suppliers data.';

    /**
     * The command's usage.
     *
     * @var string
     */
    protected $usage = 'boilerplatesuppliers:installsuppliers';

    /**
     * The command's arguments.
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The command's options.
     *
     * @var array
     */
    protected $options = [];

    /**
     * Ruta base del paquete resuelta en tiempo de ejecución.
     */
    protected string $sourcePath = '';

    //--------------------------------------------------------------------

    /**
     * Ejecuta la publicación de migraciones, corre migrate y ejecuta el seeder.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        try {
            helper('filesystem');

            $this->determineSourcePath();
            $this->publishMigration();

            $this->call('migrate');

            $seeder = Database::seeder();
            $seeder->call('julio101290\boilerplatesuppliers\Database\Seeds\BoilerplateSuppliers');
        } catch (\Throwable $e) {
            $this->showError($e);
        }
    }

    protected function publishMigration(): void
    {
        $migrationsDir = $this->sourcePath . DIRECTORY_SEPARATOR . 'Database' . DIRECTORY_SEPARATOR . 'Migrations';

        CLI::write('  Origen migraciones: ' . $migrationsDir, 'yellow');

        if (!is_dir($migrationsDir)) {
            CLI::error("No existe el directorio de migraciones: {$migrationsDir}");
            return;
        }

        $map = directory_map($migrationsDir, 1);

        if (empty($map) || !is_array($map)) {
            CLI::write('  No se encontraron migraciones para publicar.', 'yellow');
            return;
        }

        $files = array_values(array_filter($map, static fn ($file): bool => is_string($file) && str_ends_with($file, '.php')));
        sort($files);

        foreach ($files as $file) {
            $fullSource = $migrationsDir . DIRECTORY_SEPARATOR . $file;
            $content    = file_get_contents($fullSource);

            if ($content === false) {
                CLI::error("No se pudo leer: {$fullSource}");
                continue;
            }

            // Garantiza que la migración copiada a app/ tenga el namespace App\Database\Migrations
            $content = str_replace(
                'namespace julio101290\boilerplatesuppliers\Database\Migrations',
                'namespace ' . APP_NAMESPACE . '\Database\Migrations',
                $content
            );

            $this->writeFile('Database/Migrations/' . $file, $content);
        }
    }

    protected function determineSourcePath(): void
    {
        $resolved = realpath(__DIR__ . '/..');

        if ($resolved === false || $resolved === '/' || empty($resolved)) {
            CLI::error('Unable to determine the correct source directory. Bailing.');
            exit(EXIT_ERROR);
        }

        $this->sourcePath = $resolved;
    }

    /**
     * Write a file, catching any errors and showing a nicely formatted message.
     */
    protected function writeFile(string $path, string $content): void
    {
        $config  = new Autoload();
        $appPath = $config->psr4[APP_NAMESPACE] ?? APPPATH;

        // En CI 4.5–4.7 psr4[APP_NAMESPACE] puede ser string o array de rutas
        if (is_array($appPath)) {
            $appPath = $appPath[0];
        }

        $appPath   = rtrim($appPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $cleanPath = ltrim($path, '/\\');
        $fullPath  = $appPath . $cleanPath;
        $directory = dirname($fullPath);

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            CLI::error("No se pudo crear el directorio: {$directory}");
            exit(EXIT_ERROR);
        }

        if (write_file($fullPath, $content) === false) {
            CLI::error("No se pudo escribir el archivo: {$fullPath}");
            exit(EXIT_ERROR);
        }

        CLI::write(CLI::color('  created: ', 'green') . $cleanPath);
    }
}