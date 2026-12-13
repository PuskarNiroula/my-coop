<div class="data-table-actions">
    <a href="{{ route('stock.show', $stock->id) }}"
       class="data-table-action"
       title="View">
        <i class="fa-solid fa-eye"></i>
    </a>

    <a href="{{ route('stock.edit', $stock->id) }}"
       class="data-table-action"
       title="Edit">
        <i class="fa-solid fa-pen"></i>
    </a>
</div>
