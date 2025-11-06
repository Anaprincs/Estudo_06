<div>
    <form wire:submit.prevent='login'>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" wire:model='email' class="form-control" id="email" aria-describedby="emailHelp">
            @error('email')
                <span class="text danger">{{ $message }}</span>
            @enderror
            <div id="email" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" wire:model='password'class="form-control" id="password">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
