// File purpose: import the one shared demo-data file and centrally stored campus artwork into the frontend bundle.
import demoData from '../data/demo-data.json'
import campusIllustration from './assets/campus.svg'

/** Purpose: export consistent sample campus content for the local frontend experience. */
export const campusData = demoData

/** Purpose: export the illustration through the symbolic link to central demo asset storage. */
export const campusImage = campusIllustration

/** Purpose: format prices consistently with the currency configured in the shared demo-data source. */
export function formatMoney(amountCents) {
  return new Intl.NumberFormat('en', { style: 'currency', currency: campusData.campus.currency }).format(amountCents / 100)
}
