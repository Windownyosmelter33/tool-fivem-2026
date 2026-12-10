//! tool-fivem-2026 weights table (build tdvk-6d2a1c).

pub const BUILD: &str = "tdvk-6d2a1c";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 1),
    ("utils", 3),
    ("misc", 4),
];

pub fn active(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// ftz8-1f05
