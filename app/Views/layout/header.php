<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'JM Informática' ?></title>
    <style>
        /* CSS Reset e Estilos Base */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #ffffff;
            color: #000000;
            line-height: 1.5;
        }

        /* Utilidades Wireframe */
        .wf-container-center {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }

        .wf-box {
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .wf-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .wf-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #000000;
            font-size: 16px;
            color: #333333;
        }

        .wf-input::placeholder {
            color: #999999;
        }

        .wf-btn {
            background-color: #1a1a1a;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            width: 150px; /* Largura fixa como nos botões do wireframe */
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }
        
        .wf-btn-full {
            width: 100%;
        }

        .wf-btn-grey {
            background-color: #666666;
            color: #ffffff;
        }

        .wf-link {
            color: #2b5797;
            text-decoration: underline;
            font-size: 14px;
            float: right;
            margin-top: 10px;
        }

        /* Layout Dashboard com Sidebar */
        .wf-dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        .wf-sidebar {
            width: 250px;
            background-color: #555555;
            color: #ffffff;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .wf-sidebar p {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .wf-sidebar .wf-user-name {
            margin-bottom: 40px;
        }

        .wf-sidebar a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            display: block;
            margin-bottom: 15px;
        }
        
        .wf-sidebar a.logout-link {
            font-weight: normal;
            font-size: 14px;
            margin-top: 40px;
            text-decoration: underline;
        }

        .wf-main {
            flex-grow: 1;
            padding: 40px;
            background-color: #ffffff;
        }

        .wf-main-title {
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        .wf-columns {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        .wf-column {
            flex: 1;
        }

        .wf-column-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .wf-list {
            list-style: none;
        }
        
        .wf-list li {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .wf-filters {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            align-items: center;
        }

        .wf-filters input, .wf-filters select {
            padding: 8px;
            border: 1px solid #000;
            font-size: 14px;
            min-width: 150px;
        }

        .wf-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000000;
        }

        .wf-table th, .wf-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .wf-table th {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }

        .wf-table td {
            font-size: 14px;
            font-weight: bold;
        }

        .wf-alert {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #000;
            font-weight: bold;
        }
        .wf-alert-error { background-color: #ffcccc; color: #cc0000; }
        .wf-alert-success { background-color: #ccffcc; color: #006600; }
        
        .wf-actions-cell {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        .wf-actions-cell button, .wf-actions-cell a {
            border: 1px solid #000;
            background: #fff;
            padding: 4px 0;
            width: 70px;
            text-align: center;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            color: #000;
            font-weight: normal;
            display: inline-block;
            box-sizing: border-box;
        }
        .wf-actions-cell button:hover, .wf-actions-cell a:hover {
            background: #eee;
        }
    </style>
</head>
<body>
