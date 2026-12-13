<?php

namespace App\Providers;

use App\Models\Account;
use App\Models\Batch;
use App\Models\Bill;
use App\Models\BillLine;
use App\Models\CashDrawer;
use App\Models\Company;
use App\Models\CreditNote;
use App\Models\CreditNoteLine;
use App\Models\Customer;
use App\Models\DeliveryNote;
use App\Models\DeliveryNoteLine;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptLine;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Location;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\PaymentMethod;
use App\Models\PosShift;
use App\Models\PosTransaction;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Quote;
use App\Models\QuoteLine;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\ERP\Accounting\JournalService;
use App\Services\ERP\Inventory\InventoryService;
use App\Services\ERP\POS\PosService;
use App\Services\ERP\Purchasing\PurchasingService;
use App\Services\ERP\Sales\SalesService;
use Illuminate\Support\ServiceProvider;

class ErpServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(JournalService::class, function ($app) {
            return new JournalService(
                $app->make(JournalEntry::class),
                $app->make(JournalLine::class),
                $app->make(Account::class)
            );
        });

        $this->app->singleton(InventoryService::class, function ($app) {
            return new InventoryService(
                $app->make(Batch::class),
                $app->make(StockMovement::class),
                $app->make(Location::class)
            );
        });

        $this->app->singleton(PurchasingService::class, function ($app) {
            return new PurchasingService(
                $app->make(PurchaseOrder::class),
                $app->make(PurchaseOrderLine::class),
                $app->make(GoodsReceipt::class),
                $app->make(GoodsReceiptLine::class),
                $app->make(Bill::class),
                $app->make(BillLine::class),
                $app->make(Supplier::class),
                $app->make(Product::class),
                $app->make(ProductVariant::class),
                $app->make(Location::class),
                $app->make(Batch::class),
                $app->make(InventoryService::class),
                $app->make(JournalService::class)
            );
        });

        $this->app->singleton(SalesService::class, function ($app) {
            return new SalesService(
                $app->make(Quote::class),
                $app->make(QuoteLine::class),
                $app->make(Order::class),
                $app->make(OrderLine::class),
                $app->make(DeliveryNote::class),
                $app->make(DeliveryNoteLine::class),
                $app->make(Invoice::class),
                $app->make(InvoiceLine::class),
                $app->make(CreditNote::class),
                $app->make(CreditNoteLine::class),
                $app->make(Customer::class),
                $app->make(Product::class),
                $app->make(ProductVariant::class),
                $app->make(Location::class),
                $app->make(Batch::class),
                $app->make(Company::class),
                $app->make(InventoryService::class),
                $app->make(JournalService::class)
            );
        });

        $this->app->singleton(PosService::class, function ($app) {
            return new PosService(
                $app->make(PosShift::class),
                $app->make(PosTransaction::class),
                $app->make(CashDrawer::class),
                $app->make(Invoice::class),
                $app->make(InvoiceLine::class),
                $app->make(Customer::class),
                $app->make(Product::class),
                $app->make(ProductVariant::class),
                $app->make(PaymentMethod::class),
                $app->make(Location::class),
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
