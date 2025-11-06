<?php
namespace App\Http\Controllers;

use App\Models\{PurchaseOrder, PurchaseItem, Supplier, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;

class PurchaseOrderController extends Controller {
    public function index(){
        $orders = PurchaseOrder::with('supplier')->get();
        return view('purchase_orders.index', compact('orders'));
    }

    public function create(){
        $suppliers = Supplier::all();
        $products = Product::all();
        return view('purchase_orders.create', compact('suppliers','products'));
    }

    public function store(Request $request){
        $request->validate(['supplier_id'=>'required','product_id'=>'required|array']);

        $order = PurchaseOrder::create([
            'supplier_id'=>$request->supplier_id,
            'po_number'=>'PO-'.strtoupper(Str::random(6)),
            'status'=>'pending',
            'total_amount'=>array_sum($request->subtotal)
        ]);

        foreach ($request->product_id as $i=>$pid) {
            PurchaseItem::create([
                'purchase_order_id'=>$order->id,
                'product_id'=>$pid,
                'quantity'=>$request->quantity[$i],
                'price'=>$request->price[$i],
                'subtotal'=>$request->subtotal[$i]
            ]);
        }

        return redirect()->route('purchase_orders.index')->with('success','Purchase order created.');
    }

    public function downloadPDF($id){
        $order = PurchaseOrder::with(['supplier','items.product'])->findOrFail($id);
        $pdf = PDF::loadView('purchase_orders.pdf', compact('order'));
        return $pdf->download("PO-{$order->po_number}.pdf");
    }
}
