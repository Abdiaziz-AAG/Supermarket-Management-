<?php
// layout_start.php
require_once __DIR__ . '/auth.php';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nasiye Shop — POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<?php include __DIR__ . '/header.php'; ?>
<div class="container-fluid">
  <div class="row">
    <div class="col-auto p-0"><?php include __DIR__ . '/sidebar.php'; ?></div>
    <div class="col p-3">
