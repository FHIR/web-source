# Resource flu-vaccine-example-1 (Immunization)



## Resource Content

```json
{
  "resourceType" : "Immunization",
  "id" : "flu-vaccine-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-immunization|6.1.0"]
  },
  "status" : "completed",
  "vaccineCode" : {
    "coding" : [{
      "system" : "http://hl7.org/fhir/sid/cvx",
      "code" : "197",
      "display" : "Influenza, high-dose, quadrivalent, PF"
    },
    {
      "system" : "http://hl7.org/fhir/sid/ndc",
      "code" : "49281012165",
      "display" : "FLUZONE High-Dose Quadrivalent Northern Hemisphere, 10 SYRINGE, GLASS in 1 PACKAGE (49281-121-65) > .7 mL in 1 SYRINGE, GLASS (49281-121-88) (package)"
    }],
    "text" : "influenza, high-dose, quadrivalent"
  },
  "patient" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "occurrenceDateTime" : "2023-11-19T20:46:57+00:00"
}

```
