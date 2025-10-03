<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Interaction</title>
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>

</head>
<body x-data="{ulid: '', name_product: '', name_category: '', id: ''}">

    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Database Interaction - Welcome {{Auth::user()->name}}</h1>
        <div class="grid grid-cols-2">
            <div>
                <h2 class="text-xl font-bold mb-2">Product</h2>
                <form 
                action="{{ route('products.store') }}"
                method="POST" class="mb-4">
                    @csrf
                    @if($errors->any())
                        <div class="text-red-500 font-bold mb-3">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <input type="text" name="name" placeholder="Enter some data" class="border p-2 mr-2">
                    <select name="category_id" class="border p-2 mr-2">
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-blue-500 text-white p-2 rounded">Submit</button>
                </form>
        
                <h2 class="text-xl font-semibold mb-2">Stored Data:</h2>
                <ul>
                    @foreach($data as $item)
                        <li class="border-b py-2 grid grid-cols-4">
                            <div class="col-span-3">
                                {{ $item->name }}
                            </div>
                            <div class="flex justify-center gap-3">
                                <button x-on:click="name_product='{{$item->name}}';ulid='{{$item->id}}'" command="show-modal" commandfor="dialog" class="p-1 border rounded-md hover:bg-gray-200 transition cursor-pointer">
                                    Edit
                                </button>
                                <a href="{{route("products.delete", ['id'=>$item->id])}}" class="bg-red-100 p-1 border rounded-md hover:bg-gray-200 transition cursor-pointer">
                                    Delete
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <el-dialog>
                    <dialog id="dialog" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                      <el-dialog-backdrop class="fixed inset-0 bg-gray-500/75 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>
                  
                      <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                        <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <form action="{{ route('products.update')}}" method="POST">
                                <input type="hidden" name="_method" value="PUT">
                                @csrf
                                <input type="text" x-model="ulid" name="ulid" hidden>
                                <div>
                                    <input x-model="name_product" type="text" name="name" placeholder="Enter some data" class="border p-2 mr-2 w-full">
                                    <input type="submit" value="Save" class="bg-blue-500 text-white p-2 rounded mt-3 w-full">
                                </div>
                            </form>
                          </div>
                          <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="button" command="close" commandfor="dialog" class="cursor-pointer inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-red-500 sm:ml-3 sm:w-auto">Deactivate</button>
                            <button type="button" command="close" commandfor="dialog" class="cursor-pointer mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-xs inset-ring inset-ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                          </div>
                        </el-dialog-panel>
                      </div>
                    </dialog>
                  </el-dialog>
            
            </div>
            <div>
                <h2 class="text-xl font-bold mb-2">Category</h2>
                <form 
                action="{{ route('categories.store') }}"
                method="POST" class="mb-4">
                    @csrf
                    @if($errors->any())
                        <div class="text-red-500 font-bold mb-3">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <input type="text" name="name" placeholder="Enter some data" class="border p-2 mr-2">
                    <button type="submit" class="bg-blue-500 text-white p-2 rounded">Submit</button>
                </form>
        
                <h2 class="text-xl font-semibold mb-2">Stored Data:</h2>
                <ul>
                    @foreach($categories as $item)
                        <li class="border-b py-2 grid grid-cols-4">
                            <div class="col-span-3">
                                {{ $item->name }}
                                {{ $item->latestProduct->name }}
                            </div>
                            <div class="flex justify-center gap-3">
                                <button x-on:click="name_category='{{$item->name}}';id='{{$item->id}}'" command="show-modal" commandfor="dialog-category" class="p-1 border rounded-md hover:bg-gray-200 transition cursor-pointer">
                                    Edit
                                </button>
                                <a href="{{route("categories.delete", ['id'=>$item->id])}}" class="bg-red-100 p-1 border rounded-md hover:bg-gray-200 transition cursor-pointer">
                                    Delete
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <el-dialog>
                    <dialog id="dialog-category" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                      <el-dialog-backdrop class="fixed inset-0 bg-gray-500/75 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>
                  
                      <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                        <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <form action="{{ route('categories.update')}}" method="POST">
                                <input type="hidden" name="_method" value="PUT">
                                @csrf
                                <input type="text" x-model="id" name="id" hidden>
                                <div>
                                    <input x-model="name_category" type="text" name="name" placeholder="Enter some data" class="border p-2 mr-2 w-full">
                                    <input type="submit" value="Save" class="bg-blue-500 text-white p-2 rounded mt-3 w-full">
                                </div>
                            </form>
                          </div>
                          <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="button" command="close" commandfor="dialog-category" class="cursor-pointer inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-red-500 sm:ml-3 sm:w-auto">Deactivate</button>
                            <button type="button" command="close" commandfor="dialog-category" class="cursor-pointer mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-xs inset-ring inset-ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                          </div>
                        </el-dialog-panel>
                      </div>
                    </dialog>
                  </el-dialog>
            
            </div>
        </div>

    </div>


    



    </body>
</html>