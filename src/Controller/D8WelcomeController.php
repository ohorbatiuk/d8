<?php

declare(strict_types=1);

namespace Drupal\d8\Controller;

use Drupal\Core\Controller\TitleResolverInterface;
use Drupal\Core\Url;
use Drupal\service\ConfigFactoryTrait;
use Drupal\service\ControllerBase;
use Drupal\service\EntityTypeManagerTrait;
use Drupal\service\RouteMatchTrait;
use Drupal\service\StateTrait;
use Drupal\service\TitleResolverTrait;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Controller for d8 pages.
 */
class D8WelcomeController extends ControllerBase {

  use ConfigFactoryTrait;
  use EntityTypeManagerTrait;
  use RouteMatchTrait;
  use StateTrait;
  use TitleResolverTrait {
    addTitleResolver as traitAddTitleResolver;
    titleResolver as traitTitleResolver;
  }

  /**
   * {@inheritdoc}
   */
  protected function creation(): static {
    return $this
      ->addConfigFactory()
      ->addRouteMatch()
      ->addState()
      ->addTitleResolver();
  }

  /**
   * Sets the title resolver.
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface|null $container
   *   (optional) The service container. Defaults to NULL.
   *
   * @deprecated in d8:2.0.1 and is removed from d8:3.0.0. There is no
   *   replacement.
   *
   * @see https://github.com/ohorbatiuk/d8/issues/436
   */
  protected function addTitleResolver(?ContainerInterface $container = NULL): static {
    @trigger_error(__METHOD__ . '() is deprecated in d8:2.0.1 and is removed from d8:3.0.0. There is no replacement. See https://github.com/ohorbatiuk/d8/issues/436', E_USER_DEPRECATED);

    return $this->traitAddTitleResolver($container);
  }

  /**
   * Gets the title resolver.
   *
   * @deprecated in d8:2.0.1 and is removed from d8:3.0.0. There is no
   *   replacement.
   *
   * @see https://github.com/ohorbatiuk/d8/issues/436
   */
  protected function titleResolver(): TitleResolverInterface {
    @trigger_error(__METHOD__ . '() is deprecated in d8:2.0.1 and is removed from d8:3.0.0. There is no replacement. See https://github.com/ohorbatiuk/d8/issues/436', E_USER_DEPRECATED);

    return $this->traitTitleResolver();
  }

  /**
   * Re-saves site name and E-mail and shows an introduction page.
   *
   * @param \Symfony\Component\HttpFoundation\Request|null $request
   *   (optional) The request. Defaults to NULL. The $request parameter is
   *   deprecated in d8:2.0.1 and has no effect in d8:3.0.0.
   *
   * @see \Drupal\d8\Form\D8ConfigureForm::submitForm()
   * @see https://github.com/ohorbatiuk/d8/issues/436
   */
  public function page(?Request $request = NULL): RedirectResponse {
    if ($request !== NULL) {
      @trigger_error('The request is deprecated in d8:2.0.1 and has no effect in d8:3.0.0. Omit the first parameter. See https://github.com/ohorbatiuk/d8/issues/436', E_USER_DEPRECATED);
    }

    if (($values = (array) $this->state()->get('d8')) !== []) {
      $config = $this->configFactory()->getEditable('system.site');

      foreach ($values as $key => $value) {
        $config->set($key, $value);
      }

      $config->save();

      $this->state()->delete('d8');
    }

    return new RedirectResponse(Url::fromRoute('<front>')->toString());
  }

}
