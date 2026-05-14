<?php

$models = [
    'User', 'Role', 'Permission', 'Currency', 'ExchangeRate', 'PaymentTerm',
    'PaymentMethod', 'SalesOrderStatus', 'Unit', 'UnitConversion', 'Category',
    'AttributeDefinition', 'Product', 'Warehouse', 'Batch', 'StockItem',
    'StockMovement', 'InventoryAdjustment', 'Supplier', 'PurchaseOrder',
    'GoodsReceipt', 'SupplierInvoice', 'SupplierPayment', 'SupplierCreditNote',
    'Customer', 'PriceList', 'SalesOrder', 'Shipment', 'Invoice', 'Payment',
    'SalesReturn', 'CreditNote', 'Refund', 'TaxRule', 'Expense', 'CommissionRule',
    'CommissionEarned', 'Asset', 'AssetDepreciation', 'Folder', 'File', 'Tag',
];

$controllersDir = __DIR__.'/app/Http/Controllers';
$requestsDir = __DIR__.'/app/Http/Requests';

if (! is_dir($requestsDir)) {
    mkdir($requestsDir, 0755, true);
}

foreach ($models as $model) {
    // Generate Controller
    $controllerName = "{$model}Controller";
    $controllerPath = "{$controllersDir}/{$controllerName}.php";

    $modelVar = lcfirst($model);

    $content = <<<PHP
<?php

namespace App\Http\Controllers;

use App\Models\\$model;
use App\Http\Requests\\{$model}Request;
use App\Http\Resources\\{$model}Resource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class $controllerName extends ApiController
{
    public function index(Request \$request): JsonResponse
    {
        \$this->authorize('viewAny', {$model}::class);
        
        \$query = {$model}::query();
        
        // Basic dynamic filtering example
        if (\$request->has('search')) {
            // Add specific search logic here or use a trait
        }

        \$perPage = \$request->input('per_page', 15);
        \$items = \$query->paginate(\$perPage);
        
        return \$this->paginated({$model}Resource::collection(\$items), '{$model} list retrieved successfully');
    }

    public function store({$model}Request \$request): JsonResponse
    {
        \$this->authorize('create', {$model}::class);
        
        \${$modelVar} = {$model}::create(\$request->validated());
        
        return \$this->success(new {$model}Resource(\${$modelVar}), '{$model} created successfully', 201);
    }

    public function show({$model} \${$modelVar}): JsonResponse
    {
        \$this->authorize('view', \${$modelVar});
        
        return \$this->success(new {$model}Resource(\${$modelVar}), '{$model} retrieved successfully');
    }

    public function update({$model}Request \$request, {$model} \${$modelVar}): JsonResponse
    {
        \$this->authorize('update', \${$modelVar});
        
        \${$modelVar}->update(\$request->validated());
        
        return \$this->success(new {$model}Resource(\${$modelVar}), '{$model} updated successfully');
    }

    public function destroy({$model} \${$modelVar}): JsonResponse
    {
        \$this->authorize('delete', \${$modelVar});
        
        \${$modelVar}->delete();
        
        return \$this->success(null, '{$model} deleted successfully');
    }
}
PHP;

    if (! file_exists($controllerPath)) {
        file_put_contents($controllerPath, $content);
        echo "Created $controllerName\n";
    }

    // Generate Request
    $requestName = "{$model}Request";
    $requestPath = "{$requestsDir}/{$requestName}.php";

    $requestContent = <<<PHP
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class $requestName extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        // Add specific validation rules based on schema
        return [
            // Example generic rule
            // 'name' => 'required|string|max:255',
        ];
    }
}
PHP;

    if (! file_exists($requestPath)) {
        file_put_contents($requestPath, $requestContent);
        echo "Created $requestName\n";
    }
}

echo "Done.\n";
