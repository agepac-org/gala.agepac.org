<?php

it('loads properly', function () {
    $this->get('/')->assertOk();
});

it('passes smoke testing', function () {
    visit('/')
        ->assertNoSmoke()
        ->assertNoBrokenImages()
        ->assertNoAccessibilityIssues();
});

it('has not changed', function () {
    visit('/')
        ->assertScreenshotMatches();

    visit('/')->on()->mobile()
        ->assertScreenshotMatches();
})->skipOnCI();
