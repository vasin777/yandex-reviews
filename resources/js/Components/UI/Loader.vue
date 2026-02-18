<template>
    <div v-if="visible" class="local-loader" :class="{ 'local-loader--overlay': overlay }">
        <div class="loader-content">
            <div class="spinner" :class="[`spinner--${size}`, { 'spinner--fast': fast }]"></div>
            <span v-if="message" class="message">{{ message }}</span>
        </div>
    </div>
</template>

<script setup>
defineProps({
    visible: {
        type: Boolean,
        default: false
    },
    message: {
        type: String,
        default: ''
    },
    size: {
        type: String,
        default: 'medium',
        validator: (value) => ['small', 'medium', 'large'].includes(value)
    },
    fast: {
        type: Boolean,
        default: false
    },
    overlay: {
        type: Boolean,
        default: true
    }
});
</script>

<style scoped>
.local-loader {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 100px;
    z-index: 1;
}

.local-loader--overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.342);
    backdrop-filter: blur(1px);
    z-index: 2;
    min-height: 100%;
}

.loader-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    padding: 20px;
}

.spinner {
    border: 3px solid rgba(52, 152, 219, 0.2);
    border-top: 3px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.spinner--small {
    width: 30px;
    height: 30px;
    border-width: 3px;
}

.spinner--medium {
    width: 50px;
    height: 50px;
    border-width: 4px;
}

.spinner--large {
    width: 70px;
    height: 70px;
    border-width: 5px;
}

.spinner--fast {
    animation: spin 0.5s linear infinite;
}

.message {
    color: #666;
    font-size: 14px;
    font-weight: 500;
    text-align: center;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}
</style>