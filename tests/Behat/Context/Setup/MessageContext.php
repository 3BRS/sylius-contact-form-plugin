<?php

declare(strict_types=1);

namespace Tests\ThreeBRS\SyliusContactFormPlugin\Behat\Context\Setup;

use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Behat\Service\SharedStorageInterface;
use Sylius\Component\Core\Model\Customer;
use ThreeBRS\SyliusContactFormPlugin\Entity\ContactFormMessage;

final class MessageContext implements Context
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private SharedStorageInterface $sharedStorage,
    ) {
    }

    /**
     * @noinspection PhpUnused
     */
    #[Given('there is a customer :customer that submits a contact form')]
    public function thereIsACustomerThatSubmitsAContactForm(Customer $customer): void
    {
        $this->createCustomerMessage($customer, 'message');
    }

    #[Given('the customer :customer sent a contact form message :content')]
    public function theCustomerSentAContactFormMessage(Customer $customer, string $content): void
    {
        $this->createCustomerMessage($customer, $content);
    }

    #[Given('a visitor sent a contact form message :content')]
    public function aVisitorSentAContactFormMessage(string $content): void
    {
        $message = new ContactFormMessage();
        $message->setEmail('visitor@example.com');

        $this->saveMessage($message, $content);
    }

    private function createCustomerMessage(Customer $customer, string $content): void
    {
        $message = new ContactFormMessage();
        $message->setCustomerName($customer->getFullName());
        $message->setPhone($customer->getPhoneNumber());
        $message->setEmail($customer->getEmail());
        $message->setCustomer($customer);

        $this->saveMessage($message, $content);
    }

    private function saveMessage(ContactFormMessage $message, string $content): void
    {
        $message->setCreatedAt(new \DateTime());
        $message->setMessage($content);

        $this->entityManager->persist($message);
        $this->entityManager->flush();

        $this->sharedStorage->set('contact_form_message', $message);
    }
}
