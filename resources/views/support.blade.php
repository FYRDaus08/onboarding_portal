<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">IT support</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white p-6 shadow-sm rounded">
                <h3 class="font-semibold mb-3">Contact the IT helpdesk</h3>
                <dl class="grid grid-cols-3 gap-y-3 text-sm">
                    <dt class="font-semibold">Email</dt><dd class="col-span-2">helpdesk@example.com</dd>
                    <dt class="font-semibold">Phone</dt><dd class="col-span-2">Ext. 1234</dd>
                    <dt class="font-semibold">Hours</dt><dd class="col-span-2">Monday to Friday, 8:30 am to 5:30 pm</dd>
                    <dt class="font-semibold">Location</dt><dd class="col-span-2">IT Service Desk, Level 2</dd>
                    <dt class="font-semibold">Urgent, outside hours</dt><dd class="col-span-2">For a lost or stolen laptop, email the helpdesk straight away. Do not wait for the next working day.</dd>
                </dl>
            </div>

            <div class="bg-white p-6 shadow-sm rounded text-sm">
                <h3 class="font-semibold mb-3">Before you contact us</h3>
                <ul class="list-disc pl-6 space-y-1 text-gray-700">
                    <li>Search the <a href="{{ route('kb.index') }}" class="text-indigo-600 hover:underline">knowledge base</a>. Many problems have a quick fix.</li>
                    <li>Submit an <a href="{{ route('issues.index') }}" class="text-indigo-600 hover:underline">issue report</a> so we can track it.</li>
                    <li>Include your asset tag, what you were doing and the exact error message or a screenshot.</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>