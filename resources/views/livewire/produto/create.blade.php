<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>simulado_senai</title>
</head>
<body>
    <div class="">
        <div class="card position-absolute top-50 start-50 translate-middle " style="width: 18rem;">
  <div class="card-body">
   <form wire:submit='save'>
    <h1 class="text-center mt-3 mb-1"> Cadastrar Produto </h1>
  <div class="mb-3   ">
    <label for="exampleInputEmail1" class="form-label">nome</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" wire:model='nome' class="form-text"></div>
  </div>
  <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">valor</label>
    <input type="text" class="form-control" id="exampleInputPassword1" wire:model='valor'>
  </div>
  <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">quantidade</label>
    <input type="text" class="form-control" id="exampleInputPassword1" wire:model='quantidade'>
  </div>
  
  <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">estoque_minimo</label>
    <input type="text" class="form-control" id="exampleInputPassword1" wire:model='estoque_minimo'>
  </div>
    <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">descricao</label>
    <input type="text" class="form-control" id="exampleInputPassword1" wire:model='descricao'>
  </div>

</form>
</div>
<a href="#" class="btn btn-primary">Cadastrar</a>
  </div>
</div>
    
</body>
</html>
