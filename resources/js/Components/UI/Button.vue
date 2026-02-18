<template>
  <button :type="type" :disabled="disabled" @click="$emit('click', $event)" class="button" :class="[
    variant === 'outline' ? 'button-outline' : '',
    variant === 'text' ? 'button-text' : '',
    size === 'small' ? 'button-small' : '',
    size === 'large' ? 'button-large' : '',
    className
  ]">
    <span v-if="leftIcon" class="mr-2">{{ leftIcon }}</span>

    <slot>
      {{ text }}
    </slot>

    <span v-if="rightIcon" class="ml-2">{{ rightIcon }}</span>
  </button>
</template>

<script>
export default {
  name: 'Button',
  props: {
    text: { type: String, default: 'Кнопка' },
    type: { type: String, default: 'button' },
    variant: { type: String, default: 'solid' },
    size: { type: String, default: 'medium' },
    leftIcon: { type: String, default: '' },
    rightIcon: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
    className: { type: String, default: '' }
  },
  emits: ['click']
}
</script>

<style scoped>
.button {
  @apply font-inter px-[26px] pt-[3px] pb-[5px] h-[25px] top-[199px] left-[315px] bg-[#339AF0] rounded-[6px] opacity-100 rotate-0 font-semibold text-[14px] leading-[100%] tracking-[0px] text-center align-middle text-white transition-all duration-200 hover:bg-[#2b7ac0] active:bg-[#1f5a8f] focus:outline-none focus:ring-2 focus:ring-[#339AF0] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#339AF0] inline-flex items-center justify-center;
}

.button-outline {
  @apply border-2 border-[#339AF0] bg-transparent text-[#339AF0] hover:bg-[#339AF0] hover:text-white active:bg-[#2b7ac0] active:border-[#2b7ac0];
}

.button-text {
  @apply bg-transparent text-[#339AF0] hover:bg-blue-50 active:bg-blue-100 focus:ring-offset-0;
}

.button-small {
  @apply w-[100px] h-[22px] text-[12px];
}

.button-large {
  @apply w-[150px] h-[32px] text-[16px];
}
</style>