@props([
  'name',
  'value' => null,
  'options' => [],
  'label' => 'Pilih opsi',
  'disabled' => false,
  'autoSubmit' => false,
])

<div
  class="relative"
  x-data="{
    open: false,
    selected: @js((string) $value),
    items: Object.entries(@js($options)).map(([value, label]) => ({ value, label })),
    get selectedLabel() {
      return this.items.find((item) => item.value === this.selected)?.label ?? @js($label);
    },
    toggle() {
      if (@js((bool) $disabled)) return;
      this.open = !this.open;
      if (this.open) {
        this.$nextTick(() => {
          const selected = this.$refs.options?.querySelector('[aria-selected=true]');
          (selected ?? this.$refs.options?.querySelector('button'))?.focus();
        });
      }
    },
    choose(value) {
      this.selected = value;
      this.open = false;
      @if ($autoSubmit)
        this.$nextTick(() => this.$el.closest('form')?.requestSubmit());
      @else
        this.$nextTick(() => this.$refs.trigger.focus());
      @endif
    },
    moveFocus(event, direction) {
      const options = [...this.$refs.options.querySelectorAll('[role=option]')];
      const current = options.indexOf(event.currentTarget);
      const next = Math.min(options.length - 1, Math.max(0, current + direction));
      options[next]?.focus();
    }
  }"
  x-on:click.outside="open = false"
  x-on:keydown.escape.window="if (open) { open = false; $refs.trigger.focus(); }"
>
  <input type="hidden" name="{{ $name }}" :value="selected">

  <button
    x-ref="trigger"
    type="button"
    @disabled($disabled)
    class="inline-flex min-h-11 items-center justify-between gap-3 rounded-[2px] border border-mist bg-surface px-4 text-left text-xs font-medium tracking-[0.04em] text-ink transition-colors hover:border-ink/40 focus:border-accent disabled:opacity-50"
    x-on:click="toggle()"
    :aria-expanded="open"
    aria-haspopup="listbox"
    aria-controls="{{ $name }}-options"
  >
    <span x-text="selectedLabel"></span>
    <svg class="h-3.5 w-3.5 shrink-0 text-stone transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5" /></svg>
  </button>

  <div
    id="{{ $name }}-options"
    x-ref="options"
    x-show="open"
    x-cloak
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="translate-y-1 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="translate-y-1 opacity-0"
    role="listbox"
    class="absolute right-0 top-full z-40 mt-1.5 min-w-52 max-h-80 overflow-y-auto rounded-[2px] border border-mist bg-surface p-1 shadow-lg"
  >
    <template x-for="item in items" :key="item.value">
      <button
        type="button"
        role="option"
        :aria-selected="selected === item.value"
        x-on:click="choose(item.value)"
        x-on:keydown.arrow-down.prevent="moveFocus($event, 1)"
        x-on:keydown.arrow-up.prevent="moveFocus($event, -1)"
        class="flex min-h-10 w-full items-center justify-between gap-3 rounded-[2px] px-3 py-2 text-left text-xs font-medium transition-colors"
        :class="selected === item.value ? 'bg-ink text-surface' : 'text-ink hover:bg-paper'"
      >
        <span x-text="item.label"></span>
        <svg x-show="selected === item.value" class="h-3.5 w-3.5 shrink-0 text-surface" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
      </button>
    </template>
  </div>
</div>
