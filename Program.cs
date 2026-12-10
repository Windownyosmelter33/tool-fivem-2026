using System;
using System.Collections.Generic;
using System.Linq;

namespace toolfivem2026;

public static class BuildInfo
{
public sealed record Score(string Name, int Points);

    public const string Version = "tdvk-6d2a1c";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IEnumerable<Score> Ranked()
        => TOPICS.Select((t, i) => new Score(t, i * 7 + 3));
}
// suwr-87e6
