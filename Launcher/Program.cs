using System.Diagnostics;
using System.Security.Cryptography;
using System.Text.Json;

namespace Nro2Launcher;

internal static class Program
{
    [STAThread]
    private static void Main()
    {
        ApplicationConfiguration.Initialize();
        Application.Run(new LauncherForm());
    }
}

internal sealed record GameFile(string Path, string Sha256, long Size);
internal sealed record GameManifest(string Version, GameFile[] Files);

internal sealed class LauncherForm : Form
{
    private static readonly Uri BaseUri = new("http://180.93.36.20/download/pc/");
    private readonly HttpClient http = new() { Timeout = TimeSpan.FromMinutes(10) };
    private readonly Label status = new() { Dock = DockStyle.Top, Height = 60, TextAlign = ContentAlignment.MiddleCenter, Text = "Sẵn sàng cập nhật NRO 2" };
    private readonly ProgressBar progress = new() { Dock = DockStyle.Top, Height = 24 };
    private readonly Button play = new() { Dock = DockStyle.Bottom, Height = 46, Text = "Cập nhật và chơi" };

    public LauncherForm()
    {
        Text = "NRO 2 Launcher";
        ClientSize = new Size(420, 170);
        FormBorderStyle = FormBorderStyle.FixedSingle;
        MaximizeBox = false;
        Controls.Add(play);
        Controls.Add(progress);
        Controls.Add(status);
        play.Click += async (_, _) => await UpdateAndPlayAsync();
    }

    private async Task UpdateAndPlayAsync()
    {
        play.Enabled = false;
        var gameRoot = Path.GetFullPath(Path.Combine(AppContext.BaseDirectory, "game"));
        try
        {
            status.Text = "Đang kiểm tra phiên bản...";
            using var response = await http.GetAsync(new Uri(BaseUri, "manifest.json"));
            response.EnsureSuccessStatusCode();
            var manifestBytes = await response.Content.ReadAsByteArrayAsync();
            var signatureText = await http.GetStringAsync(new Uri(BaseUri, "manifest.sig"));
            using var publicKey = typeof(LauncherForm).Assembly.GetManifestResourceStream("NRO2.ManifestPublicKey")
                ?? throw new InvalidDataException("Thiếu khóa xác minh bản cập nhật.");
            using var reader = new StreamReader(publicKey);
            using var rsa = RSA.Create();
            rsa.ImportFromPem(reader.ReadToEnd());
            if (!rsa.VerifyData(manifestBytes, Convert.FromBase64String(signatureText.Trim()), HashAlgorithmName.SHA256, RSASignaturePadding.Pss))
                throw new InvalidDataException("Chữ ký bản cập nhật không hợp lệ.");
            var manifest = JsonSerializer.Deserialize<GameManifest>(manifestBytes,
                new JsonSerializerOptions { PropertyNameCaseInsensitive = true });
            if (manifest?.Files is not { Length: > 0 }) throw new InvalidDataException("Danh sách tệp cập nhật trống.");
            Directory.CreateDirectory(gameRoot);
            progress.Maximum = manifest.Files.Length;
            progress.Value = 0;

            foreach (var file in manifest.Files)
            {
                var relative = file.Path.Replace('\\', '/');
                if (relative.StartsWith('/') || relative.Split('/').Any(p => p is ".." or "" or ".") ||
                    Uri.TryCreate(relative, UriKind.Absolute, out _))
                    throw new InvalidDataException("Đường dẫn tệp cập nhật không hợp lệ.");
                var target = Path.GetFullPath(Path.Combine(gameRoot, relative));
                if (!target.StartsWith(gameRoot + Path.DirectorySeparatorChar, StringComparison.OrdinalIgnoreCase))
                    throw new InvalidDataException("Đường dẫn tệp vượt ngoài thư mục game.");
                if (File.Exists(target) && new FileInfo(target).Length == file.Size &&
                    await HashAsync(target) == file.Sha256.ToLowerInvariant())
                {
                    progress.Value++;
                    continue;
                }

                status.Text = $"Đang tải {relative} ({progress.Value + 1}/{progress.Maximum})";
                Directory.CreateDirectory(Path.GetDirectoryName(target)!);
                var temporary = target + ".download";
                try
                {
                    using var download = await http.GetAsync(new Uri(BaseUri, relative), HttpCompletionOption.ResponseHeadersRead);
                    download.EnsureSuccessStatusCode();
                    await using (var source = await download.Content.ReadAsStreamAsync())
                    await using (var destination = new FileStream(temporary, FileMode.Create, FileAccess.Write, FileShare.None))
                        await source.CopyToAsync(destination);
                    if (new FileInfo(temporary).Length != file.Size || await HashAsync(temporary) != file.Sha256.ToLowerInvariant())
                        throw new InvalidDataException($"Tệp {relative} không khớp mã kiểm tra.");
                    File.Move(temporary, target, true);
                }
                finally
                {
                    if (File.Exists(temporary)) File.Delete(temporary);
                }
                progress.Value++;
            }

            var executable = Path.Combine(gameRoot, "NRO2.exe");
            if (!File.Exists(executable)) throw new FileNotFoundException("Thiếu tệp chạy game.", executable);
            status.Text = $"Đã cập nhật bản {manifest.Version}. Đang mở game...";
            Process.Start(new ProcessStartInfo(executable) { WorkingDirectory = gameRoot, UseShellExecute = true });
            Close();
        }
        catch (Exception ex)
        {
            status.Text = "Không thể cập nhật: " + ex.Message;
            play.Enabled = true;
        }
    }

    private static async Task<string> HashAsync(string path)
    {
        await using var stream = File.OpenRead(path);
        return Convert.ToHexString(await SHA256.HashDataAsync(stream)).ToLowerInvariant();
    }
}
