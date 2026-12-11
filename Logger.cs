using System;
using System.Collections.Generic;
using System.Linq;

namespace terrariasoftware2026;

public static class BuildInfo
{
    public const string Version = "gbqb-3c7b63";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// tp9g-6c0f
