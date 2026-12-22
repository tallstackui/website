<?php

declare(strict_types=1);

namespace App\Enums\Examples\Form;

class Textarea
{
    public const string BASIC = <<<'HTML'
    <x-textarea />
    HTML;

    public const string ASTERISK = <<<'HTML'
    <x-textarea label="Description" required />
    HTML;

    public const string RESIZE = <<<'HTML'
    <x-textarea resize />
    HTML;

    public const string RESIZE_AUTO = <<<'HTML'
    <x-textarea resize-auto />
    HTML;

    public const string LABEL_HINT = <<<'HTML'
    <x-textarea label="Name" hint="Insert the description" />
    HTML;

    public const string READONLY_DISABLED = <<<'HTML'
    <x-textarea label="Readonly" value="Readonly text" readonly />
    <x-textarea label="Disabled" value="Disabled text" disabled />
    HTML;

    public const string COUNT = <<<'HTML'
    <div class="space-y-8">
        <x-textarea maxlength="10" count />

        <!-- Only character quantity -->
        <x-textarea count />
    </div>
    HTML;

    public const string CUSTOMIZATION = <<<'HTML'
    TallStackUi::customize()
        ->form('textarea')
        ->block('block', 'classes');
    HTML;
}
