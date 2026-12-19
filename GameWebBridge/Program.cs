using System;
using System.IO;
using System.Net;
using System.Net.Sockets;
using System.Net.WebSockets;
using System.Threading;
using System.Threading.Tasks;

// Transports game protocol bytes unchanged. The existing game server remains
// responsible for accounts, characters, combat and database persistence.
internal static class Program
{
    private static readonly SemaphoreSlim Slots = new SemaphoreSlim(100, 100);
    private static readonly object LogLock = new object();

    private static void Log(string message)
    {
        lock (LogLock)
            File.AppendAllText("C:\\Nro2Data\\GameWebBridge\\bridge.log", DateTime.UtcNow.ToString("o") + " " + message + Environment.NewLine);
    }

    private static void Main()
    {
        var listener = new HttpListener();
        listener.Prefixes.Add("http://127.0.0.1:8765/game-ws/");
        listener.Start();
        Console.WriteLine("NRO2 WebSocket bridge listening on 127.0.0.1:8765");
        while (true)
        {
            var context = listener.GetContext();
            Task.Run(() => Handle(context));
        }
    }

    private static async Task Handle(HttpListenerContext context)
    {
        if (!context.Request.IsWebSocketRequest)
        {
            context.Response.StatusCode = 400;
            context.Response.Close();
            return;
        }
        if (!await Slots.WaitAsync(0))
        {
            context.Response.StatusCode = 503;
            context.Response.Close();
            return;
        }
        try
        {
            using (var game = new TcpClient())
            {
                await game.ConnectAsync(IPAddress.Loopback, 14445);
                var web = (await context.AcceptWebSocketAsync(null)).WebSocket;
                Log("websocket connected");
                using (web)
                using (var stream = game.GetStream())
                {
                    var upstream = WebToGame(web, stream);
                    var downstream = GameToWeb(stream, web);
                    await Task.WhenAny(upstream, downstream);
                    Log("websocket disconnected");
                    try { web.Abort(); } catch { }
                }
            }
        }
        catch (Exception error)
        {
            Log("bridge error: " + error.GetType().Name);
            try { context.Response.Abort(); } catch { }
        }
        finally
        {
            Slots.Release();
        }
    }

    private static async Task WebToGame(WebSocket web, Stream stream)
    {
        var bytes = new byte[8192];
        var loggedFirstPacket = false;
        while (web.State == WebSocketState.Open)
        {
            var result = await web.ReceiveAsync(new ArraySegment<byte>(bytes), CancellationToken.None);
            if (result.MessageType == WebSocketMessageType.Close) break;
            if (result.MessageType != WebSocketMessageType.Binary) break;
            if (result.Count > 0)
            {
                if (!loggedFirstPacket) { Log("first web packet: " + result.Count + " bytes"); loggedFirstPacket = true; }
                await stream.WriteAsync(bytes, 0, result.Count);
            }
        }
    }

    private static async Task GameToWeb(Stream stream, WebSocket web)
    {
        var bytes = new byte[8192];
        var loggedFirstPacket = false;
        while (web.State == WebSocketState.Open)
        {
            var count = await stream.ReadAsync(bytes, 0, bytes.Length);
            if (count == 0) break;
            if (!loggedFirstPacket) { Log("first game packet: " + count + " bytes"); loggedFirstPacket = true; }
            await web.SendAsync(new ArraySegment<byte>(bytes, 0, count), WebSocketMessageType.Binary, true, CancellationToken.None);
        }
    }
}
