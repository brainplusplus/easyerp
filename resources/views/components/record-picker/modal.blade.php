
<div class="modal" x-show="isOpen">
    <div class="modal-content">
        <h2>Select Record</h2>

        <input wire:model="search" type="text" placeholder="Search...">

        <ul>
            @foreach($records as $record)
                <li wire:click="selectRecord({{ $record->id }})">
                    {{ implode(' | ', $record->only($searchFields)) }}
                </li>
            @endforeach
        </ul>

        <div>
            {{ $records->links() }}
        </div>
    </div>
</div>
