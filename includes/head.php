<?php
/** Shared <head>. Pages set $pageTitle, and optionally $layout = 'portal' | 'auth' | 'public'. */
$layout = $layout ?? 'public';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Welcome') ?> | <?= APP_NAME ?></title>
  <meta name="description" content="LecturerConnect helps students book academic support appointments with their lecturers.">
  <link rel="icon" type="image/svg+xml" href="<?= asset('icons/favicon.svg') ?>">
  <link rel="stylesheet" href="<?= asset('vendor/fonts/nunito.css') ?>">
  <link rel="stylesheet" href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <?php if ($layout === 'auth'): ?><link rel="stylesheet" href="<?= asset('css/auth.css') ?>"><?php endif; ?>
  <?php if ($layout === 'portal'): ?><link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
