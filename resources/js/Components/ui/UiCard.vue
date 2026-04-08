<template>
  <div :class="['rounded-xl border border-slate-200 bg-white p-4 shadow-sm', customClass]">
    <header v-if="title || subtitle || hasHeaderSlot" class="mb-4">
      <slot name="header">
        <h3 v-if="title" class="text-base font-semibold text-slate-800">{{ title }}</h3>
        <p v-if="subtitle" class="text-sm text-slate-500">{{ subtitle }}</p>
      </slot>
    </header>
    <div>
      <slot />
    </div>
  </div>
</template>

<script setup>
import { computed, useSlots } from 'vue'

const props = defineProps({
  title: String,
  subtitle: String,
  customClass: { type: String, default: '' },
})

const slots = useSlots()

const hasHeaderSlot = computed(() => !!slots.header)
</script>
