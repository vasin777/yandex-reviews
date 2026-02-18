<template>
    <component :is="tag"
        class="font-semibold text-[16px] leading-[20px] tracking-[0.2px] text-[#252733]"
        :class="[sizeClass, customClass]">
        <slot>{{ text }}</slot>
    </component>
</template>

<script>
export default {
    name: 'PageTitle',
    props: {
        text: { type: String, default: '' },
        tag: { type: String, default: 'h1' },
        size: { type: String, default: 'md' },
        class: { type: String, default: '' }
    },
    computed: {
        customClass() {
            return this.class
        },
        sizeClass() {
            const sizes = {
                sm: 'text-sm leading-[18px]',
                md: 'text-[16px] leading-[20px]',
                lg: 'text-[20px] leading-[24px]',
                xl: 'text-[24px] leading-[28px]'
            }
            return sizes[this.size] || sizes.md
        }
    }
}
</script>