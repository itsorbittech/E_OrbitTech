<?php

namespace App\Providers;

use App\Services\ERP\Accounting\JournalService;
use App\Services\ERP\Inventory\InventoryService;
use App\Services\ERP\Purchasing\PurchasingService;
use App\Services\ERP\Sales\SalesService;
use App\Services\ERP\POS\PosService;
use Illuminate\Support\ServiceProvider;

class ErpServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(JournalService::class, function ($app) {
            return new JournalService(
                $app->make(\App\Models\JournalEntry::class),
                $app->make(\App\Models\JournalLine::class),
                $app->make(\App\Models\Account::class)
            );
        });

        $this->app->singleton(InventoryService::class, function ($app) {
            return new InventoryService(
                $app->make(\App\Models\Batch::class),
                $app->make(\App\Models\StockMovement::class),
                $app->make(\App\Models\Location::class)
            );
        });

        $this->app->singleton(PurchasingService::class, function ($app) {
            return new PurchasingService(
                $app->make(\App\Models\PurchaseOrder::class),
                $app->make(\App\Models\PurchaseOrderLine::class),
                $app->make(\App\Models\GoodsReceipt::class),
                $app->make(\App\Models\GoodsReceiptLine::class),
                $app->make(\App\Models\Bill::class),
                $app->make(\App\Models\BillLine::class),
                $app->make(\App\Models\Supplier::class),
                $app->make(\App\Models\Product::class),
                $app->make(\App\Models\ProductVariant::class),
                $app->make(\App\Models\Location::class),
                $app->make(\App\Models\Batch::class),
                $app->make(InventoryService::class),
                $app->make(JournalService::class)
            );
        });

        $this->app->singleton(SalesService::class, function ($app) {
            return new SalesService(
                $app->make(\App\Models\Quote::class),
                $app->make(\App\Models\QuoteLine::class),
                $app->make(\App\Models\Order::class),
                $app->make(\App\Models\OrderLine::class),
                $app->make(\App\Models\DeliveryNote::class),
                $app->make(\App\Models\DeliveryNoteLine::class),
                $app->make(\App\Models\Invoice::class),
                $app->make(\App\Models\InvoiceLine::class),
                $app->make(\App\Models\CreditNote::class),
                $app->make(\App\Models\CreditNoteLine::class),
                $app->make(\App\Models\Customer::class),
                $app->make(\App\Models\Product::class),
                $app->make(\App\Models\ProductVariant::class),
                $app->make(\App\Models\Location::class),
                $app->make(\App\Models\Batch::class),
                $app->make(\App\Models\Company::class),
                $app->make(InventoryService::class),
                $app->make(JournalService::class)
            );
        });

        $this->app->singleton(PosService::class, function ($app) {
            return new PosService(
                $app->make(\App\Models\PosDevice::class),
                $app->make(\App\Models\PosShift::class),
                $app->make(\App\Models\PosTransaction::class),
                $app->make(\App\Models\CashDrawer::class),
                $app->make(\App\Models\Invoice::class),
                $app->make(\App\Models\InvoiceLine::class),
                $app->make(\App\Models\Customer::class),
                $app->make(\App\Models\Product::class),
                $app->make(\App\Models\ProductVariant::class),
                $app->make(\App\Models\PaymentMethod::class),
                $app->make(\App\Models\Location::class),
                $app->make(InventoryService::class),
                $app->make(JournalService::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}