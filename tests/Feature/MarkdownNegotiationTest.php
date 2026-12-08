<?php

beforeEach(fn () => $this->withoutVite());

test('homepage serves Markdown when requested by content negotiation', function () {
    $response = $this->withHeader('Accept', 'text/markdown')->get('/');

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/markdown; charset=utf-8')
        ->assertHeader('Vary', 'Accept')
        ->assertHeader('Link', '<https://vumbiventures.com/llms.txt>; rel="describedby"; type="text/plain"; title="LLM site guide"')
        ->assertSee('# Vumbi Ventures', false)
        ->assertSee('https://vumbiventures.com/discover', false)
        ->assertSee('https://vumbiventures.com/faq', false);
});

test('homepage continues to serve HTML by default and advertises the LLM guide', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/html; charset=UTF-8')
        ->assertHeader('Link', '<https://vumbiventures.com/llms.txt>; rel="describedby"; type="text/plain"; title="LLM site guide"');
});
