<template>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
      <thead class="bg-slate-50 text-slate-700">
        <tr>
          <th v-for="column in columns" :key="column.key" class="px-3 py-2">{{ column.label }}</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <tr v-for="(item, index) in items" :key="item.id || index" class="hover:bg-slate-50">
          <td v-for="column in columns" :key="column.key + '-' + index" class="px-3 py-2">
            <slot name="cell" :item="item" :column="column">
              {{ column.value ? column.value(item) : item[column.key] }}
            </slot>
          </td>
        </tr>
        <tr v-if="items.length === 0">
          <td :colspan="columns.length" class="px-3 py-2 text-center text-slate-500">No data available</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
const props = defineProps({
  columns: { type: Array, default: () => [] },
  items: { type: Array, default: () => [] },
})
</script>
