@message_form
Feature: Viewing a contact form message in the account
  In order to follow the conversation with the store
  As a Customer
  I want to view my own contact form messages only

  Background:
    Given the store operates on a single channel in "United States"
    And I am logged in as "lucy@teamlucifer.com"

  @ui
  Scenario: Viewing my own message
    Given the customer "lucy@teamlucifer.com" sent a contact form message "Where is my order?"
    When I view the contact form message in my account
    Then I should see the contact form message "Where is my order?"

  @ui
  Scenario: Being unable to view a message of another customer
    Given the customer "chloe@teamlucifer.com" sent a contact form message "Please cancel my order"
    When I try to view the contact form message in my account
    Then I should be redirected to my contact form messages
    And I should not see the contact form message "Please cancel my order"

  @ui
  Scenario: Being unable to view a message of a visitor
    Given a visitor sent a contact form message "Do you ship abroad?"
    When I try to view the contact form message in my account
    Then I should be redirected to my contact form messages
    And I should not see the contact form message "Do you ship abroad?"

  @ui
  Scenario: Being unable to view a message that does not exist
    When I try to view a contact form message that does not exist
    Then I should be informed that the contact form message does not exist
