<?php

declare(strict_types=1);

namespace Tests\ThreeBRS\SyliusContactFormPlugin\Behat\Context\Ui\Shop;

use Behat\Behat\Context\Context;
use Behat\Step\Then;
use Behat\Step\When;
use Sylius\Behat\Service\SharedStorageInterface;
use Tests\ThreeBRS\SyliusContactFormPlugin\Behat\Pages\Shop\Account\Message\IndexPageInterface;
use Tests\ThreeBRS\SyliusContactFormPlugin\Behat\Pages\Shop\Account\Message\ShowPageInterface;
use ThreeBRS\SyliusContactFormPlugin\Entity\ContactFormMessage;
use Webmozart\Assert\Assert;

final class AccountMessageContext implements Context
{
    private const NON_EXISTENT_MESSAGE_ID = 0;

    public function __construct(
        private IndexPageInterface $indexPage,
        private ShowPageInterface $showPage,
        private SharedStorageInterface $sharedStorage,
    ) {
    }

    #[When('I view the contact form message in my account')]
    public function iViewTheContactFormMessageInMyAccount(): void
    {
        $this->showPage->open(['id' => $this->getMessageId()]);
    }

    #[When('I try to view the contact form message in my account')]
    public function iTryToViewTheContactFormMessageInMyAccount(): void
    {
        $this->showPage->tryToOpen(['id' => $this->getMessageId()]);
    }

    #[When('I try to view a contact form message that does not exist')]
    public function iTryToViewAContactFormMessageThatDoesNotExist(): void
    {
        $this->showPage->tryToOpen(['id' => self::NON_EXISTENT_MESSAGE_ID]);
    }

    #[Then('I should see the contact form message :content')]
    public function iShouldSeeTheContactFormMessage(string $content): void
    {
        Assert::true($this->showPage->hasMessage($content));
    }

    #[Then('I should not see the contact form message :content')]
    public function iShouldNotSeeTheContactFormMessage(string $content): void
    {
        Assert::false($this->showPage->hasMessage($content));
    }

    #[Then('I should be redirected to my contact form messages')]
    public function iShouldBeRedirectedToMyContactFormMessages(): void
    {
        $this->indexPage->verify();
    }

    #[Then('I should be informed that the contact form message does not exist')]
    public function iShouldBeInformedThatTheContactFormMessageDoesNotExist(): void
    {
        Assert::true($this->showPage->isNotFound());
    }

    private function getMessageId(): ?int
    {
        $message = $this->sharedStorage->get('contact_form_message');
        assert($message instanceof ContactFormMessage);

        return $message->getId();
    }
}
