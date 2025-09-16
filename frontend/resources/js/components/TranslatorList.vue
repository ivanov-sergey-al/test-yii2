<script setup>
    const props = defineProps({
        title: {type: String, required: true},
        list: {type: Array, required: true},
    })
</script>

<template>
    <div class="component">
        <div>
            <h1 class="mb-4">{{ title }}</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th>Расписание</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in list">
                        <td>{{ item.id }}</td>
                        <td>{{ item.name }}</td>
                        <td>{{ item.surname }}</td>
                        <td>{{ item.schedule }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
    .component {
        margin: 200px 0;
        display: flex;
        justify-content: center;
    }

    
</style>