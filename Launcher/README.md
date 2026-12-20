# NRO 2 Windows launcher

Build `NRO2-Launcher.exe` with .NET 9 on Windows:

```powershell
dotnet publish Nro2Launcher.csproj -c Release -r win-x64 --self-contained true -p:PublishSingleFile=true -p:IncludeNativeLibrariesForSelfExtract=true --source https://api.nuget.org/v3/index.json
```

Upload the Windows Unity build under `/download/pc/`, keeping its directory structure. Generate `/download/pc/manifest.json` with:

```powershell
python make_manifest.py C:\path\to\UnityNro2-Windows 0.0.1 C:\path\to\manifest.json
```

Publish game files first, then `manifest.json` and `manifest.sig`. Sign the exact UTF-8 bytes of `manifest.json` with RSA-PSS and SHA-256 using the private key stored outside this repository. The public key is embedded in the launcher. The direct VPS endpoint is used because Cloudflare challenges programmatic downloads; signed manifests and per-file SHA-256 checks protect the update files in transit. The launcher downloads each changed file into its `game` subdirectory, checks SHA-256 and size, then opens `NRO2.exe`. Keep the launcher outside `game` so it can update game files. A Unity executable update may require the user to close a running game before relaunching.
