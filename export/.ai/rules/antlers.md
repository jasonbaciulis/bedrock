---
paths:
  - "resources/views/**"
---

# Templating

## Antlers Rules

- Use Statamic tags, not PHP
- Prefer relationships over manual lookups
- Handle missing data gracefully

### Use view-matter inside components to declare props

Note that props have to be declared at the very top even before any comments

```antlers
---
variant: 'dark'
class: ''
---

{{# Comment #}}

<div {{ view:class | attribute:class }}>
    <div class="{{ view:variant }}">
        {{ slot }}
    </div>
</div>
```

### Use view-matter to output variant styles

```antlers
---
variants:
  white:
    background: 'bg-white'
    text: 'text-gray'
  dark:
    background: 'bg-black'
    text: 'text-white'
---
<section class="{{ view:variants:{variant}:background }} {{ view:variants:{variant}:text }}">
    ...
</section>
```

### Output attributes with modifiers, not `{{ if }}`

Inside an HTML tag, output an attribute with the `attribute` modifier or with `?=`. Do not put `{{ if }}` around an attribute.

- Use `attribute` when the attribute gets the value of the variable. The modifier writes nothing when the value is empty, `null` or `false`.
- Use `?=` when the attribute has a fixed value, such as `aria-hidden="true"` or `loading="lazy"`, or for a boolean HTML attribute, such as `multiple`.
- Do not use `attribute` with a boolean for an attribute that takes the values `"true"` and `"false"`, such as `aria-hidden`. For `true`, the modifier writes only the name (`aria-hidden`), and browsers read an empty `aria-*` value as the default. `to_string` writes `aria-hidden="1"`, and `bool_string` writes `aria-hidden="false"`.

Incorrect:

```antlers
<div {{ if view:id }}id="{{ view:id }}"{{ /if }} {{ if view:decorative }}aria-hidden="true"{{ /if }}>
```

Correct:

```antlers
<div {{ view:id | attribute:id }} {{ view:decorative ?= 'aria-hidden="true"' }}>
```

Exceptions: use `{{ if }}` when:

- One condition controls two or more attributes, or selects between different attributes.
- The modifier version needs a nested ternary or a second condition. `{{ if }}` is easier to read.

```antlers
<ui-switch
    {{ if view:x_model }}
        x-effect="$el.checked = Boolean({{ view:x_model }})"
        @checkedchange="{{ view:x_model }} = $event.detail.value"
    {{ /if }}
>

<ui-tabs-panel
    {{ if !view:selected }}{{ view:hidden_until_found ? 'hidden="until-found"' : 'hidden' }}{{ /if }}
>
```

### Pass static booleans without a colon

Antlers turns the strings `"true"` and `"false"` into booleans. A literal boolean in a bound parameter does not work: `:multiple="true"` arrives as `false`. Use `:` only with a variable or an expression.

```antlers
<s:include:components.ui.form.select multiple="true" />
<s:include:components.ui.form.select :multiple="multiple" />
```

### Do not put `=` in a string inside an Antlers expression

Inside `{{ }}`, Antlers reads `name=value` in a quoted string as a tag parameter when a space comes before it. The page fails with a `TypeError` from `PathDataManager::getData()`. This breaks Tailwind attribute variants such as `data-[orientation=vertical]:h-full` in a `['…', view:class] | classes` array. Write these classes in the plain `class` attribute outside `{{ }}`, or put them in a view-matter value and use that value in the array. Brackets without `=`, such as `grid-cols-[auto_1fr]`, are safe.

```antlers
class="grid {{ view:class }} data-[orientation=vertical]:h-full"
```

### Use modifiers for formatting

Example:

```antlers
{{ title }}
{{ content | markdown }}
```

### Use component tag syntax for Antlers

Examples:

```antlers
<s:collection:blog limit="5">
    <a href="{{ url }}">{{ title }}</a>
</s:collection:blog>

<s:partial:components.ui.button variant="primary">
    View all
</s:partial:components.ui.button>
```

## Prohibited Practices

- Inline PHP in templates
- Direct facade usage in views
- Hard-coded content assumptions
- Bypassing blueprints or the design system

## Error Handling

Templates must:
- Fail gracefully
- Avoid fatal errors when content is missing
- Provide sensible fallbacks

Content editors should never be able to break the site.

## Reusing the Design System

Always check if you can reuse UI components in `resources/views/components/`, such as `components.ui.text` for body text sizes, or partials/fragments in `resources/views/partials/`.
Also, check `resources/css/components` for reusable CSS classes, and `resources/css/utilities` for the utilities, such as the heading classes `.h1`–`.h6` in `headings.css`.

### Use the button component for every button

- Render every button and button-styled link with `components.ui.button`. Do not write raw `btn btn--*` classes in templates.
- Pass extra icons or `sr-only` text in the slot. Pass attributes with the props of the component (`id`, `aria_label`, …) and Alpine bindings with the `x_*` props (`x_click`, `x_aria_expanded`, `x_ref`, …). When an attribute has no prop, add one to the component.
- Write raw `.btn` classes only when the component cannot output the element. Tell the user in your report when you do this.
- Exception: an element that uses only the base `.btn` class, with no variant or size, can be a plain `<button>` or `<a>`. The component adds no styling to it.

### Use `include` with scoped slots to change the items of a component

When a component loops over items and a caller needs different markup for each item, do not copy the component. Give it a scoped slot, and call it with `include`.

- Use `include`, not `partial`. The `partial` tag renders its slot before the partial, so the partial cannot send data into the slot. An `include` slot renders when the view outputs it, with the parameters that the view gives.
- The component keeps the loop and the behaviour (root element, `x-model`, ids, scripts). It sends the item data with `{{ slot :name="value" }}`.
- Keep the default item markup in the `{{ else }}` branch, so that callers without a slot do not change.
- Put the shared part of each item in its own include, for example `components.ui.form.radio`. Use it in the default markup and in the slots.
- An include is isolated. The view gets only its parameters and its view-matter. The slot content gets the variables of the caller and the slot parameters. A slot parameter replaces a caller variable that has the same name.

Component (`components/ui/form/radio-group.antlers.html`):

```antlers
<ui-radio-group {{ view:class | attribute:class }} ...>
    {{ foreach:options as="value|option" }}
        {{ if slot }}
            {{ slot :value="value" :option="option" id="{view:id}-{value | slugify}-option" /}}
        {{ else }}
            <label class="flex items-center gap-3">
                <s:include:components.ui.form.radio id="{view:id}-{value | slugify}-option" :value="value" />
                {{ option ?? value }}
            </label>
        {{ /if }}
    {{ /foreach:options }}
</ui-radio-group>
```

Caller (`components/ui/form/image-choice.antlers.html`):

```antlers
<s:include:components.ui.form.radio-group :options="view:options | key_by('key')" class="grid gap-3">
    <label class="rounded-xl border p-2">
        <img src="{{ option:image }}" alt="" />
        {{ option:label }}
        <s:include:components.ui.form.radio :id="id" :value="value" />
    </label>
</s:include:components.ui.form.radio-group>
```

When a caller must change layout classes (for example `gap-*` or `grid-cols-*`), put the default classes in the `class` prop of the view-matter (`class: 'grid gap-4'`). Do not merge them with `classes`, because the caller cannot remove a default class.
