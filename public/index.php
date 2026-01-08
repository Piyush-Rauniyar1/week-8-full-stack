<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../db.php';

use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory;

$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';

// Ensure cache directory exists
if (!is_dir($cache)) {
    mkdir($cache, 0777, true);
}

$filesystem = new Filesystem();
$container = new Container();
$events = new Dispatcher($container);

$bladeCompiler = new BladeCompiler($filesystem, $cache);

$resolver = new EngineResolver();
$resolver->register('blade', function () use ($bladeCompiler, $filesystem) {
    return new CompilerEngine($bladeCompiler, $filesystem);
});

$finder = new FileViewFinder($filesystem, [$views]);
$viewFactory = new Factory($resolver, $finder, $events);
$viewFactory->addExtension('blade.php', 'blade');

// Instantiate model and controller
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

$studentModel = new Student($conn);
$controller = new StudentController($studentModel, $viewFactory);

$page = $_GET['page'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($page) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit($id);
        break;
    case 'update':
        $controller->update($id);
        break;
    case 'delete':
        $controller->delete($id);
        break;
    default:
        $controller->index();
}
