<template>
    <div class="select-wrapper" :class="{ 'select-disabled': disabled }">
        <label v-if="label" :for="id" class="select-label">{{ label }}</label>
        <select :id="id" :value="modelValue" @change="onChange" :disabled="disabled" class="select"
            :class="[size === 'small' ? 'select-small' : '', size === 'large' ? 'select-large' : '', className]">
            <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
            <option v-for="option in options" :key="option.value" :value="option.value" :disabled="option.disabled">
                {{ option.label }}
            </option>
        </select>
        <span v-if="hint" class="select-hint">{{ hint }}</span>
    </div>
</template>

<script>
export default {
    name: 'Select',
    props: {
        modelValue: {
            type: [String, Number, Boolean],
            default: ''
        },
        options: {
            type: Array,
            required: true,
            validator: (value) => {
                return value.every(option =>
                    typeof option === 'object' &&
                    option.hasOwnProperty('value') &&
                    option.hasOwnProperty('label')
                );
            }
        },
        label: {
            type: String,
            default: ''
        },
        placeholder: {
            type: String,
            default: ''
        },
        hint: {
            type: String,
            default: ''
        },
        disabled: {
            type: Boolean,
            default: false
        },
        size: {
            type: String,
            default: 'medium',
            validator: (value) => ['small', 'medium', 'large'].includes(value)
        },
        className: {
            type: String,
            default: ''
        },
        id: {
            type: String,
            default: () => `select-${Math.random().toString(36).substr(2, 9)}`
        }
    },
    emits: ['update:modelValue', 'change'],
    methods: {
        onChange(event) {
            this.$emit('update:modelValue', event.target.value);
            this.$emit('change', event.target.value);
        }
    }
}
</script>

<style scoped>
.select-wrapper {
    @apply inline-flex flex-col max-h-[25px];
}

.select-label {
    @apply text-[12px] font-medium text-gray-700 mb-1;
}

.select {
    @apply px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed transition-all duration-200;
    min-width: 120px;
}

.select-small {
    @apply px-2 py-1 text-[12px];
    min-width: 100px;
}

.select-large {
    @apply px-4 py-3 text-base;
    min-width: 150px;
}

.select-hint {
    @apply text-xs text-gray-500 mt-1;
}

.select-disabled {
    @apply opacity-70;
}

.select option {
    @apply py-1;
}

.select option:disabled {
    @apply text-gray-400 bg-gray-50;
}

@media (prefers-color-scheme: dark) {
    .select {
        @apply bg-gray-800 border-gray-600 text-white;
    }

    .select-label {
        @apply text-gray-300;
    }

    .select:disabled {
        @apply bg-gray-700 text-gray-400;
    }
}
</style>