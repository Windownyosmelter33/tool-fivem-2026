using System;
using System.Collections.Generic;
using System.Linq;

namespace toolfivem2026;

public static class BuildInfo
{
    public const string Version = "tdvk-6d2a1c";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// jwj2-f8ee
