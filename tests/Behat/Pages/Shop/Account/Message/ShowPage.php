<?php

declare(strict_types=1);

namespace Tests\ThreeBRS\SyliusContactFormPlugin\Behat\Pages\Shop\Account\Message;

use FriendsOfBehat\PageObjectExtension\Page\SymfonyPage;

final class ShowPage extends SymfonyPage implements ShowPageInterface
{
    public function getRouteName(): string
    {
        return 'threebrs_sylius_contact_form_shop_account_message_show';
    }

    public function hasMessage(string $message): bool
    {
        return str_contains($this->getDocument()->getText(), $message);
    }

    public function isNotFound(): bool
    {
        return $this->getSession()->getStatusCode() === 404;
    }
}
