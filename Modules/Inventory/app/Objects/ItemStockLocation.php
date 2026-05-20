<?php

namespace Modules\Inventory\Objects;

class ItemStockLocation
{
    public $companyId;
    public $locationId;
    public $itemId;
    public $qtyOnHand;
    public $qtyFreeToUse;
    public $qtyIncoming;
    public $qtyOutgoing;
}
