<script setup>
import { computed } from 'vue'

const props = defineProps({
    section_title: { type: String, default: '' },
    card_one_title: { type: String, default: '' },
    card_one_body: { type: String, default: '' },
    card_two_title: { type: String, default: '' },
    card_two_body: { type: String, default: '' },
    card_three_title: { type: String, default: '' },
    card_three_body: { type: String, default: '' },
})

const cards = computed(() => [
    { title: props.card_one_title, body: props.card_one_body },
    { title: props.card_two_title, body: props.card_two_body },
    { title: props.card_three_title, body: props.card_three_body },
])
</script>

<template>
    <section class="cards-block">
        <h3 class="cards-block__title">{{ section_title }}</h3>

        <div class="cards-block__grid">
            <article v-for="card in cards" :key="card.title" class="cards-block__card">
                <p class="cards-block__index">Card</p>
                <h4>{{ card.title }}</h4>
                <p>{{ card.body }}</p>
            </article>
        </div>
    </section>
</template>

<style scoped>
.cards-block {
    display: grid;
    gap: 1rem;
}

.cards-block__title {
    margin: 0;
    color: var(--color-text);
    font-size: 1.8rem;
}

.cards-block__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1rem;
}

.cards-block__card {
    padding: 1.3rem;
    border-radius: 1.25rem;
    background: white;
    border: 1px solid color-mix(in srgb, var(--color-primary) 12%, white);
    box-shadow: 0 16px 30px rgba(15, 23, 42, 0.06);
}

.cards-block__index {
    margin: 0 0 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-size: 0.74rem;
    color: var(--color-secondary);
    font-weight: 700;
}

.cards-block__card h4 {
    margin: 0 0 0.55rem;
    color: var(--color-text);
}

.cards-block__card p:last-child {
    margin: 0;
    color: color-mix(in srgb, var(--color-text) 75%, white);
    line-height: 1.75;
}
</style>
