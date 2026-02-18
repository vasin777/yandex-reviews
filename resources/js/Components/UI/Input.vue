<template>
  <input name="input" :type="type" :value="modelValue" :placeholder="placeholder" :disabled="disabled"
    @input="$emit('update:modelValue', $event.target.value)" @blur="$emit('blur')" @focus="$emit('focus')" class="input"
    :class="{
      'input-error': error
    }" />
</template>

<script>
export default {
  name: 'Input',
  props: {
    modelValue: {
      type: [String, Number],
      default: ''
    },
    type: {
      type: String,
      default: 'text'
    },
    placeholder: {
      type: String,
      default: ''
    },
    disabled: {
      type: Boolean,
      default: false
    },
    error: {
      type: Boolean,
      default: false
    }
  },
  emits: ['update:modelValue', 'blur', 'focus']
}
</script>

<style scoped>
.input {
  @apply w-full h-[24px] px-[14px] py-[6px] bg-white border border-[#DCE4EA] rounded-[6px] opacity-100 rotate-0 text-sm text-gray-700 placeholder:text-gray-400 outline-none box-border transition-colors duration-200 focus:border-[#3498db] focus:shadow-[0_0_0_3px_rgba(52,152,219,0.1)] disabled:opacity-50 disabled:cursor-not-allowed;
}

.input-error {
  @apply border-red-500 focus:border-red-500 focus:shadow-[0_0_0_3px_rgba(231,76,60,0.1)];
}
</style>