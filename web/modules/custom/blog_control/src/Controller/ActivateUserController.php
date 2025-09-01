<?php

namespace Drupal\blog_control\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Controller to activate a user linked to a node.
 */
class ActivateUserController extends ControllerBase {

  /**
   * Activate the user linked to the given node.
   *
   * @param int $uid
   *   The user ID of the account to activate.
   */
  public function activateUser($uid) {
    if ($uid) {
      $user = User::load($uid);

      if ($user) {
        if (method_exists($user, 'activate')) {
          $user->activate();
        }
        else {
          $user->set('status', 1);
        }
        $user->save();

        $this->messenger()->addStatus($this->t('User %name has been activated.', [
          '%name' => $user->getAccountName(),
        ]));
      }
      else {
        $this->messenger()->addError($this->t('User not found.'));
      }
    }

    return new RedirectResponse('/admin/people');
  }

}
