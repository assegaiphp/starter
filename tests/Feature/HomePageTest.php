<?php

use Assegai\App\AppController;
use Assegai\App\AppService;
use Assegai\Core\Attributes\Http\Get;
use Assegai\Core\Config\ProjectConfig;

it('builds the starter home page', function () {
  $view = (new AppService(new ProjectConfig()))->createHomePageView();

  expect($view->data)
    ->toHaveKey('projectName', 'starter')
    ->toHaveKey('status', 'starter is running.')
    ->toHaveKeys(['title', 'titleNote', 'summary', 'websiteLink', 'guideLink', 'supportLink']);
});

it('preserves both home aliases and registers the replacement as the GET handler', function () {
  $service = new AppService(new ProjectConfig());
  $controller = new AppController($service);
  $expected = $service->createHomePageView();

  expect($service->home()->data)->toBe($expected->data)
    ->and($controller->home()->data)->toBe($expected->data)
    ->and($controller->showHomePage()->data)->toBe($expected->data)
    ->and((new ReflectionMethod(AppController::class, 'showHomePage'))->getAttributes(Get::class))->toHaveCount(1)
    ->and((new ReflectionMethod(AppController::class, 'home'))->getAttributes(Get::class))->toBe([]);
});
