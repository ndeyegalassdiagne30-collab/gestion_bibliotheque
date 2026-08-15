<?php
/**
 * Style partagé par les pages d'erreur.
 *
 * Ces pages étant rendues sans gabarit, elles ne peuvent pas s'appuyer sur
 * la feuille de style de l'application : le style est donc embarqué ici,
 * en reprenant les mêmes couleurs.
 */
?>
<style>
    :root {
        --prune: #5C1F57;
        --prune-hover: #4A1946;
        --prune-100: #EFE4EE;
        --page: #F7F6F8;
        --surface: #FFFFFF;
        --border: #E7E3E9;
        --text: #2A222B;
        --muted: #6B6270;
        --faint: #9C94A1;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        min-height: 100vh;
        display: grid;
        place-items: center;
        padding: 1.5rem;
        background: var(--page);
        color: var(--text);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    .box {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(42, 34, 43, .04);
        padding: 3rem 3.5rem;
        text-align: center;
        max-width: 34rem;
    }

    .code {
        margin: 0;
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
        color: var(--prune);
    }

    h1 {
        margin: 1rem 0 0;
        font-size: 1.375rem;
        font-weight: 700;
    }

    .lead {
        margin: .5rem 0 0;
        color: var(--muted);
        font-size: .9375rem;
    }

    .detail {
        margin: 1.25rem 0 0;
        padding: .875rem 1rem;
        background: #FBFAFC;
        border: 1px solid var(--border);
        border-radius: 10px;
        text-align: left;
        font-size: .75rem;
        color: var(--muted);
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .btn {
        display: inline-block;
        margin-top: 1.75rem;
        padding: .625rem 1.25rem;
        border-radius: 10px;
        background: var(--prune);
        color: #FFFFFF;
        font-size: .875rem;
        font-weight: 600;
        text-decoration: none;
    }

    .btn:hover { background: var(--prune-hover); }
</style>
