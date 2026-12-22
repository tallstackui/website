<?php

declare(strict_types=1);

namespace App\Enums\Examples\Form;

class Toggle
{
    public const string BASIC = <<<'HTML'
    <x-toggle />
    HTML;

    public const string LABEL = <<<'HTML'
    <x-toggle label="Receive Alert" />
    <x-toggle label="Receive Alert" position="left" />
    HTML;

    public const string READONLY_DISABLED = <<<'HTML'
    <x-toggle label="Readonly" checked readonly />
    <x-toggle label="Disabled" checked disabled />
    HTML;

    public const string ASTERISK = <<<'HTML'
    <x-toggle label="I agree to the terms" required />

    <x-toggle required>
        <x-slot:label>
            I agree to the <a href="#">terms and conditions</a>
        </x-slot:label>
    </x-toggle>
    HTML;

    public const string HTML = <<<'HTML'
    <x-toggle>
        <x-slot:label>
            I agree to the <a href="#">terms and conditions</a>
        </x-slot:label>
    </x-toggle>
    HTML;

    public const string LABEL_LEFT = <<<'HTML'
    <x-toggle>
        <x-slot:label left>
            I agree to the <a href="#">terms and conditions</a>
        </x-slot:label>
    </x-toggle>
    HTML;

    public const string ALIGNMENT = <<<'HTML'
    <x-toggle>
        <x-slot:label>
            Align on Middle
        </x-slot:label>
    </x-toggle>

    <x-toggle>
        <x-slot:label start>
            Align on Start
        </x-slot:label>
    </x-toggle>
    HTML;

    public const string SIZES = <<<'HTML'
    <x-toggle xs />
    <x-toggle sm />
    <x-toggle md />
    <x-toggle lg />
    HTML;

    public const string COLORS = <<<'HTML'
    <x-toggle label="Primary" />
    <x-toggle color="secondary" label="Secondary" />
    <x-toggle color="slate" label="Slate" />
    <x-toggle color="gray" label="Gray" />
    <x-toggle color="zinc" label="Zinc" />
    <x-toggle color="neutral" label="Neutral" />
    <x-toggle color="stone" label="Stone" />
    <x-toggle color="red" label="Red" />
    <x-toggle color="orange" label="Orange" />
    <x-toggle color="amber" label="Amber" />
    <x-toggle color="yellow" label="Yellow" />
    <x-toggle color="lime" label="Lime" />
    <x-toggle color="green" label="Green" />
    <x-toggle color="emerald" label="Emerald" />
    <x-toggle color="teal" label="Teal" />
    <x-toggle color="cyan" label="Cyan" />
    <x-toggle color="sky" label="Sky" />
    <x-toggle color="blue" label="Blue" />
    <x-toggle color="indigo" label="Indigo" />
    <x-toggle color="violet" label="Violet" />
    <x-toggle color="purple" label="Purple" />
    <x-toggle color="fuchsia" label="Fuchsia" />
    <x-toggle color="pink" label="Pink" />
    <x-toggle color="rose" label="Rose" />
    <x-toggle color="mauve" label="Mauve" />
    <x-toggle color="olive" label="Olive" />
    <x-toggle color="mist" label="Mist" />
    <x-toggle color="taupe" label="Taupe" />
    <x-toggle color="black" label="Black" />
    HTML;

    public const string CUSTOMIZATION = <<<'HTML'
    TallStackUi::customize()
        ->form('toggle')
        ->block('block', 'classes');
    HTML;
}
