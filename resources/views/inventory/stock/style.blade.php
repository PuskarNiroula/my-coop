
<style>
    .stock-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stock-summary-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 19px;
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(18, 59, 42, 0.035);
    }

    .stock-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 43px;
        height: 43px;
        border-radius: 10px;
        background: #edf3ef;
        color: #315b40;
        font-size: 17px;
    }

    .stock-icon-green {
        background: #e9f6ed;
        color: #25834a;
    }

    .stock-icon-orange {
        background: #fff5df;
        color: #b77b16;
    }

    .stock-icon-red {
        background: #fff0ed;
        color: #cf5544;
    }

    .stock-summary-card span {
        display: block;
        margin-bottom: 5px;
        color: #859188;
        font-size: 11px;
    }

    .stock-summary-card strong {
        color: #234a36;
        font-size: 22px;
        font-weight: 700;
    }

    @media (max-width: 1100px) {
        .stock-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .stock-summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
