<template>
  <nav>
    <ul>
      <li>Dashboard</li>
      <li>Users</li>
      <li>Accounts</li>
      <li>Transactions</li>
      <li>Contact Requests</li>
      <li>What's New</li>
    </ul>
  </nav>
  <div>
    {{ view }}
  </div>
</template>

<script>
export default {
  data() {
    return {
      view: 'Admin'
    };
  }
}
</script>
