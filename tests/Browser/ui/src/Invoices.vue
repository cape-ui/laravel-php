<script setup>
import { onMounted } from 'vue';
import { DataTable, SelectMenu, ViewProfileMenu, useDataTable, useViewProfiles } from '@cape-ui/cape-ui/vue';

const props = defineProps({
    dataUrl: { type: String, required: true },
    storeUrl: { type: String, required: true },
    profileUrl: { type: String, required: true },
    profiles: { type: Array, default: () => [] },
});

const DEFAULTS = { q: '', status: '', view: '' };

const statuses = [
    { value: 'open', label: 'Open' },
    { value: 'paid', label: 'Paid' },
];

const { state, rows, meta, loading, error, setFilter, reload, fetchData } = useDataTable(props.dataUrl, {
    defaults: DEFAULTS,
    filterKeys: ['status'],
    clientOnly: ['view'],
});

const views = useViewProfiles({
    state,
    defaults: DEFAULTS,
    keys: ['q', 'status'],
    storeUrl: props.storeUrl,
    profileUrl: props.profileUrl,
    initial: props.profiles,
    apply: (payload, options = {}) => reload({ resetPage: true, ...options }),
});

onMounted(() => {
    if (!views.openDefault()) {
        fetchData();
    }
});
</script>

<template>
    <main class="mx-auto flex max-w-4xl flex-col gap-4 p-6">
        <DataTable id="invoices" :rows="rows" :meta="meta" :col-count="2" :loading="loading" :error="error" error-message="Could not load invoices" @retry="reload()">
            <template #toolbar>
                <div class="flex items-center gap-3">
                    <div class="w-48">
                        <SelectMenu :model-value="state.status" :options="statuses" variant="filter" placeholder="Status" empty-value="" @update:model-value="setFilter('status', $event)" />
                    </div>
                    <ViewProfileMenu
                        class="ml-auto"
                        :profiles="views.profiles.value"
                        :active="views.active.value"
                        :changed="views.changed.value"
                        :dirty="views.dirty.value"
                        :busy="views.busy.value"
                        @apply="views.open"
                        @reset="views.reset"
                        @save="views.save"
                        @update="views.replace"
                        @rename="views.rename"
                        @remove="views.remove"
                        @set-default="views.setDefault(true)"
                        @unset-default="views.setDefault(false)"
                    />
                </div>
            </template>

            <template #head>
                <th class="px-3 py-2 text-left">Number</th>
                <th class="px-3 py-2 text-left">Customer</th>
            </template>

            <tr v-for="row in rows" :key="row.id">
                <td class="px-3 py-2">{{ row.number }}</td>
                <td class="px-3 py-2">{{ row.customer }}</td>
            </tr>
        </DataTable>
    </main>
</template>
