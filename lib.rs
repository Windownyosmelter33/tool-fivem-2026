//! tool-fivem-2026 weights table (build tdvk-6d2a1c).

pub const BUILD: &str = "tdvk-6d2a1c";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 5),
    ("utils", 9),
    ("misc", 6),
];

pub fn heavy(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// 9z2b-9afb
