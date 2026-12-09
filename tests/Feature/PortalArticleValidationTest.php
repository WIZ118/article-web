<?php

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('keeps validation feedback and submitted values on the submitted article form', function () {
    $user = User::create([
        'name' => 'Article Author',
        'email' => 'author@example.com',
        'password' => bcrypt('Password123!'),
    ]);

    foreach (['First article', 'Second article'] as $title) {
        $article = new Article;
        $article->user_id = $user->id;
        $article->name = $title;
        $article->description = $title.' content';
        $article->save();
    }

    $this->actingAs($user, 'user');
    $url = route('portal.articles.index');

    $this->from($url)->post($url, [])
        ->assertRedirect($url)
        ->assertSessionHasErrorsIn('createArticle', ['name', 'description', 'image']);

    $createResponse = $this->get($url)
        ->assertOk()
        ->assertSee('value="First article"', false)
        ->assertSee('value="Second article"', false)
        ->assertSee('>First article content</textarea>', false)
        ->assertSee('>Second article content</textarea>', false);

    expect($createResponse->getContent())
        ->toMatch('/id="new-name"[^>]*class="[^"]*is-invalid/')
        ->toMatch('/id="new-description"[^>]*class="[^"]*is-invalid/')
        ->toMatch('/id="new-image"[^>]*class="[^"]*is-invalid/')
        ->not->toMatch('/id="(?:name|description|image)-\d+"[^>]*class="[^"]*is-invalid/');

    $this->from($url)->patch($url, [
        'id' => (string) $article->id,
        'name' => 'x',
        'description' => '',
    ])->assertRedirect($url)
        ->assertSessionHasErrorsIn('updateArticle', ['name', 'description']);

    $updateResponse = $this->get($url)
        ->assertOk()
        ->assertSee('value="First article"', false)
        ->assertSee('id="new-name" name="name" value=""', false);

    expect($updateResponse->getContent())
        ->toMatch('/id="name-'.$article->id.'"[^>]*value="x"[^>]*class="[^"]*is-invalid/')
        ->not->toMatch('/id="new-name"[^>]*class="[^"]*is-invalid/');
});
