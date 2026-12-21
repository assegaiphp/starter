<?php

namespace Assegai\App;

use Assegai\Core\Attributes\Controller;
use Assegai\Core\Attributes\Http\Get;
use Assegai\Core\Rendering\View;

/**
 * The controller for the app.
 *
 * @package Assegai\App
 */
#[Controller(path: '')]
class AppController
{
  public function __construct(protected AppService $appService)
  {
  }

  /**
   * Show the home page.
   *
   * @return View The home page view.
   */
  #[Get]
  public function showHomePage(): View
  {
    return $this->appService->createHomePageView();
  }

  /**
   * @deprecated Use showHomePage(). Scheduled for removal in Starter 0.13.0.
   */
  public function home(): View
  {
    return $this->showHomePage();
  }
}
