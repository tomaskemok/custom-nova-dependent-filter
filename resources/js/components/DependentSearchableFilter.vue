<template>
  <div>
    <searchable-select
      :options="filteredOptions"
      :searchable="true"
      v-model="selected"
      @input="updateValue"
      :placeholder="placeholder"
    />
  </div>
</template>

<script>
export default {
  props: {
    options: Array,
    parents: Array,
    value: [String, Number, Array],
    placeholder: String,
    resourceName: String,
    filterKey: String,
    filter: Object,
  },
  data() {
    return {
      selected: this.value,
    };
  },
  computed: {
    filteredOptions() {
      // Filtra las opciones según los valores de los filtros padres
      // Puedes personalizar esta lógica según tu backend
      return this.options;
    },
  },
  watch: {
    value(val) {
      this.selected = val;
    },
    parents: {
      handler() {
        this.fetchOptions();
      },
      deep: true,
    },
  },
  methods: {
    updateValue(val) {
      this.$emit('input', val);
    },
    fetchOptions() {
      // Lógica para obtener opciones dinámicamente según los filtros padres
      // Puedes hacer una petición a la API Nova aquí
    },
  },
};
</script>
