<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>simulado_senai</title>
</head>
<body>
    <div>
   <form>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">nome</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" wire:model='nome' class="form-text"></div>
  </div>
  
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">email</label>
    <input type="email" class="form-control" id="exampleInputPassword1" wire:model='email'>
  </div>
    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">senha</label>
    <input type="password" class="form-control" id="exampleInputPassword1" wire:model='password'>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
    
</body>
</html>
