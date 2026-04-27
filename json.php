require("dotenv").config();
const { ethers } = require("ethers");
const axios = require("axios");

const provider = new ethers.JsonRpcProvider(process.env.RPC_URL);

// Example ERC20 ABI (balance check)
const ERC20_ABI = [
  "function balanceOf(address owner) view returns (uint256)",
  "function decimals() view returns (uint8)",
  "function symbol() view returns (string)"
];

// Example tokens on Base (you can expand this list)
const TOKENS = [
  {
    name: "USDC",
    address: "0xd9aaec86b65d86f6a7b5d8c8c7b66b6d7a6c2f5f"
  },
  {
    name: "DAI",
    address: "0x50c5725949a6f0c72e6c4a641f24049a917db0cb"
  }
];

async function checkBalances(wallet) {
  console.log(`Checking wallet: ${wallet}\n`);

  for (let token of TOKENS) {
    try {
      const contract = new ethers.Contract(token.address, ERC20_ABI, provider);

      const [balance, decimals, symbol] = await Promise.all([
        contract.balanceOf(wallet),
        contract.decimals(),
        contract.symbol()
      ]);

      const formatted = ethers.formatUnits(balance, decimals);

      if (Number(formatted) > 0) {
        console.log(`✅ ${symbol}: ${formatted}`);
      } else {
        console.log(`❌ ${symbol}: 0`);
      }
    } catch (err) {
      console.log(`Error checking ${token.name}`);
    }
  }
}

// Optional: check airdrop APIs (example)
async function checkAirdropAPI(wallet) {
  try {
    const res = await axios.get(`https://api.airdropchecker.xyz/${wallet}`);
    console.log("\n🎁 Airdrops:", res.data);
  } catch (err) {
    console.log("\nNo API airdrops found or API unavailable");
  }
}

// Run
const walletAddress = process.argv[2];

if (!walletAddress) {
  console.log("Usage: node checker.js <wallet_address>");
  process.exit(1);
}

(async () => {
  await checkBalances(walletAddress);
  await checkAirdropAPI(walletAddress);
})();
