# NRO2 browser bridge

`Program.cs` forwards binary WebSocket messages to the existing game server on
`127.0.0.1:14445`. It does not read or write the game database. The Unity WebGL
client uses `wss://nro2.online/game-ws/`; APK and Windows clients continue using
TCP port 14445. All clients therefore use the same game state and accounts.

On the Windows VPS, compile with the .NET Framework compiler and run the binary
as a startup task. Bind only to `127.0.0.1:8765`, then let Apache proxy
`/game-ws/` to `ws://127.0.0.1:8765/game-ws/` with `mod_proxy_wstunnel`.
The Unity WebGL build goes in `/play/`; copy `webgl.htaccess` there as `.htaccess`
so Apache serves compressed JavaScript and WebAssembly with the correct headers.

The bridge is transport only. A successful WebSocket upgrade does not prove that
the Unity client has logged in or loaded a map; those require a browser test.
