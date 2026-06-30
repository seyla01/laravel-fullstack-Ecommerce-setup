<script setup>
import { computed } from 'vue'
import { STATUS_BADGE_CLASSES } from '../../constants'

const props = defineProps({
  status: {
    type: String,
    required: true
  },
  capitalize: {
    type: Boolean,
    default: true
  }
})

const badgeClass = computed(() => {
  return STATUS_BADGE_CLASSES[props.status] || 'bg-gray-100 text-gray-800'
})

const displayStatus = computed(() => {
  return props.capitalize ? props.status.charAt(0).toUpperCase() + props.status.slice(1) : props.status
})
</script>

<template>
  <span :class="['px-3 py-1 rounded-full text-xs font-medium', badgeClass]">
    {{ displayStatus }}
  </span>
</template>
