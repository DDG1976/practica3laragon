@extends('app.base')
@section('title')
    Inicio
@endsection
@section('content')

<section class="bg-gray-50 dark:bg-gray-900">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
      <a href="#" class="flex items-center mb-6 text-2xl font-semibold text-gray-900 dark:text-white">
          <img class="w-32 h-32 mr-2" src={{ asset('Imagenes/img/121.jpg') }} alt="logo">
      </a>
      <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
          <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
              <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                  Create an account
              </h1>
              <form class="space-y-4 md:space-y-6" action="{{ route('GuardarenDB') }}"
              method="POST" enctype="multipart/form-data">
              @csrf
              @if (session('creado'))
                <script>
                    document.addEventListener('DOMContentLoaded', function(){
                    Swal.fire({
                    title:"Aviso!",
                    text:"Usuario Creado Correctamente",
                    icon:"success"
                    }); 
                });
                </script>
              @endif
                <div>
                      <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900 dark:text-dark">Your Name</label>
                      <input type="text" name="name" id="nm" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"@error('NAME')@enderror placeholder="name@company.com" required="">
                            @error('name')  
                                <p class="bg-danger-500 text-black my-2 text-center p-2">
                                     {{ $message }}
                                 </p>   
                            @enderror  
                </div>
                <div>
                      <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-dark">Your email</label>
                      <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"@error('email')@enderror placeholder="name@company.com" required="">
                        @error('email')  
                            <p class="bg-danger-500 text-black my-2 text-center p-2">
                                 {{ $message }}
                            </p>   
                        @enderror 
                    </div>
                  <div>
                      <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-dark">Password</label>
                      <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" @error('password')@enderror required="">
                        @error('password')  
                            <p class="bg-danger-500 text-black my-2 text-center p-2">
                                 {{ $message }}
                            </p>   
                        @enderror 
                    </div>
                  <div>
                      <label for="confirm-password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-dark">Confirm password</label>
                      <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                  </div>
                 <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-dark" for="file_input">Upload file</label>
                    <input name="img" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" id="file_input" type="file">
                <button type="submit" 
                        class="w-full text-white bg-black hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-400 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Registrar
                    </button>
                </form>
          </div>
      </div>
  </div>
</section>
@endsection