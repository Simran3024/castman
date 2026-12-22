<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index()
    {
        return view('admin.enquiries.index', ['items' => Enquiry::latest()->paginate(20)]);
    }

    public function show($id)
    {
        $item = Enquiry::findOrFail($id);
        $item->update(['is_read' => true]);

        return view('admin.enquiries.show', compact('item'));
    }

    public function destroy($id)
    {
        Enquiry::findOrFail($id)->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function destroyMany(Request $request)
    {
        $request->validate(['ids' => 'required|array'], ['ids.required' => 'Please select the item(s) to delete.']);
        Enquiry::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Selected enquiries deleted.');
    }
}
