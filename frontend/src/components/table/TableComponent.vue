<template>
  <table class="table">
    <thead>
      <tr>
        <th v-for="col in columns" :key="col">{{ String(col).toUpperCase() }}</th>
        <th>AÇÕES</th> 
      </tr>
    </thead>

    <tbody>
      <tr v-for="(row, index) in rows" :key="index">
        <td v-for="col in columns" :key="col">
          {{ row[col] }}
        </td>

        <td>
          <slot name="actions" :row="row" :index="index"></slot>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<script>
export default {
  props: ["columns", "rows"]
}
</script>

<style>
.table {
  width: 100%;
  border-collapse: collapse;
  font-family: Arial, sans-serif;
}

.table th {
  background: #f2f2f2;
  padding: 8px 10px;
  font-size: 13px;
  font-weight: bold;
  border: 1px solid #d9d9d9;
  text-align: left;
}

.table td {
  padding: 8px 10px;
  border: 1px solid #e0e0e0;
  font-size: 13px;
}

.table tr:nth-child(even) {
  background: #fafafa;
}

.table tbody tr:hover {
  background: #f0f5ff;
}

.table td:last-child,
.table th:last-child {
  width: 50px;
  white-space: nowrap;
  justify-items: center;
  align-items: center;
}
</style>
