<template>
  <button
    :class="buttonClasses"
    :type="type"
    :disabled="disabled"
    @click="handleClick"
  >
    <slot />
  </button>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'default' },
  size: { type: String, default: 'md' },
  disabled: { type: Boolean, default: false },
  class: { type: String, default: '' },
})

const emits = defineEmits(['click'])

const variantClasses = {
  default: 'bg-sky-600 text-white hover:bg-sky-500 focus-visible:ring-sky-500',
  secondary: 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 focus-visible:ring-slate-400',
  success: 'bg-emerald-600 text-white hover:bg-emerald-500 focus-visible:ring-emerald-500',
  danger: 'bg-rose-600 text-white hover:bg-rose-500 focus-visible:ring-rose-500',
}

const sizeClasses = {
  sm: 'px-3 py-1.5 text-xs',
  md: 'px-4 py-2 text-sm',
  lg: 'px-5 py-2.5 text-base',
}

const buttonClasses = computed(() => {
  return [
    'inline-flex items-center justify-center rounded-md font-semibold shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60',
    variantClasses[props.variant] || variantClasses.default,
    sizeClasses[props.size] || sizeClasses.md,
    props.class
  ].join(' ')
})

const handleClick = event => {
  if (!props.disabled) emits('click', event)
}
</script>
