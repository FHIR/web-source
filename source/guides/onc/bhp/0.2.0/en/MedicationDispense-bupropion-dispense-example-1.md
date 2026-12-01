# Resource bupropion-dispense-example-1 (MedicationDispense)



## Resource Content

```json
{
  "resourceType" : "MedicationDispense",
  "id" : "bupropion-dispense-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationdispense|6.1.0"]
  },
  "status" : "completed",
  "medicationCodeableConcept" : {
    "coding" : [{
      "system" : "http://www.nlm.nih.gov/research/umls/rxnorm",
      "code" : "993532",
      "display" : "bupropion hydrochloride 200 MG"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "quantity" : {
    "value" : 30,
    "unit" : "pills",
    "system" : "http://unitsofmeasure.org"
  },
  "whenHandedOver" : "2016-12-08T06:38:52Z",
  "dosageInstruction" : [{
    "text" : "200 mg daily"
  }]
}

```
