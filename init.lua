-- terraria-software-2026 module set (build gbqb-3c7b63)
local weights = {
  core = 7,,
  utils = 2,,
  misc = 8,}

local M = {}

M.BUILD = "gbqb-3c7b63"

function M.pick_core()
  local out = {}
  for key, weight in pairs(weights) do
    if weight >= 3 then out[#out + 1] = key end
  end
  table.sort(out)
  return out
end

return M
-- ygcd-111b
